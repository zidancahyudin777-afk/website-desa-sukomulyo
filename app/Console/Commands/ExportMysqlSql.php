<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class ExportMysqlSql extends Command
{
    protected $signature = 'app:export-mysql-sql {--output=database/infinityfree-import.sql}';

    protected $description = 'Ekspor skema dan seluruh data SQLite menjadi file SQL kompatibel MySQL/phpMyAdmin.';

    public function handle(): int
    {
        $outputPath = (string) $this->option('output');
        $fullPath = str_starts_with($outputPath, DIRECTORY_SEPARATOR) || preg_match('/^[A-Za-z]:\\\\/', $outputPath)
            ? $outputPath
            : base_path($outputPath);

        $connection = DB::connection();
        if ($connection->getDriverName() !== 'sqlite') {
            $this->error('Perintah ini hanya mendukung koneksi sumber SQLite.');

            return self::FAILURE;
        }

        $tables = collect($connection->select("SELECT name FROM sqlite_master WHERE type = 'table' AND name NOT LIKE 'sqlite_%' ORDER BY name"))
            ->pluck('name')
            ->all();

        $lines = [
            '-- Export SQLite -> MySQL untuk InfinityFree / phpMyAdmin',
            '-- Dihasilkan pada: ' . now()->format('Y-m-d H:i:s'),
            '-- PENTING: Pastikan APP_KEY di .env produksi SAMA dengan lokal agar kolom terenkripsi tetap terbaca.',
            '',
            "SET FOREIGN_KEY_CHECKS=0;",
            "SET SQL_MODE='NO_AUTO_VALUE_ON_ZERO';",
            "SET NAMES utf8mb4;",
            '',
        ];

        $summary = [];

        foreach ($tables as $table) {
            $lines[] = "-- --------------------------------------------------------";
            $lines[] = "-- Struktur tabel `{$table}`";
            $lines[] = "-- --------------------------------------------------------";
            $lines[] = "DROP TABLE IF EXISTS `{$table}`;";
            $lines[] = $this->buildCreateTable($connection, $table);
            $lines[] = '';

            $rows = $connection->table($table)->get();
            $count = $rows->count();
            $summary[$table] = $count;

            if ($count > 0) {
                $lines[] = "-- Data tabel `{$table}` ({$count} baris)";
                $columns = array_keys((array) $rows->first());
                $colList = implode(', ', array_map(fn ($c) => "`{$c}`", $columns));

                foreach ($rows->chunk(100) as $chunk) {
                    $valueRows = [];
                    foreach ($chunk as $row) {
                        $rowArr = (array) $row;
                        $vals = array_map(fn ($c) => $this->formatSqlValue($rowArr[$c] ?? null), $columns);
                        $valueRows[] = '(' . implode(', ', $vals) . ')';
                    }
                    $lines[] = "INSERT INTO `{$table}` ({$colList}) VALUES\n" . implode(",\n", $valueRows) . ';';
                }
                $lines[] = '';
            }
        }

        $lines[] = 'SET FOREIGN_KEY_CHECKS=1;';
        $lines[] = '';

        File::ensureDirectoryExists(dirname($fullPath));
        File::put($fullPath, implode("\n", $lines));

        $this->info("Berhasil mengekspor ke: {$outputPath}");
        foreach ($summary as $table => $count) {
            $this->line("- {$table}: {$count} baris");
        }

        return self::SUCCESS;
    }

    private function buildCreateTable($connection, string $table): string
    {
        $columns = $connection->select("PRAGMA table_info(\"{$table}\")");
        $indexes = $connection->select("PRAGMA index_list(\"{$table}\")");
        $foreignKeys = $connection->select("PRAGMA foreign_key_list(\"{$table}\")");

        $pkCols = collect($columns)
            ->filter(fn ($col) => (int) $col->pk > 0)
            ->sortBy('pk')
            ->pluck('name')
            ->all();

        $fkCols = collect($foreignKeys)->pluck('from')->all();
        $singleIntPk = count($pkCols) === 1;

        $defs = [];
        foreach ($columns as $col) {
            $isPk = in_array($col->name, $pkCols, true);
            $isIntPk = $singleIntPk && $isPk && str_contains(strtolower((string) $col->type), 'int');
            $isFk = in_array($col->name, $fkCols, true) || str_ends_with($col->name, '_id');

            $mysqlType = $this->mapColumnType((string) $col->type, $isIntPk, $isFk);
            $nullable = ($col->notnull || $isPk) ? 'NOT NULL' : 'NULL';
            $extra = $isIntPk ? ' AUTO_INCREMENT' : '';

            $defaultSql = '';
            if (! $isIntPk && $col->dflt_value !== null) {
                $defaultSql = ' DEFAULT ' . $this->mapDefaultValue((string) $col->dflt_value, $mysqlType);
            } elseif (! $isIntPk && ! $col->notnull && ! $isPk) {
                $defaultSql = ' DEFAULT NULL';
            }

            $defs[] = "  `{$col->name}` {$mysqlType} {$nullable}{$defaultSql}{$extra}";
        }

        if (! empty($pkCols)) {
            $pkSql = implode(', ', array_map(fn ($c) => "`{$c}`", $pkCols));
            $defs[] = "  PRIMARY KEY ({$pkSql})";
        }

        foreach ($indexes as $idx) {
            if (($idx->origin ?? '') === 'pk') {
                continue;
            }
            $idxCols = collect($connection->select("PRAGMA index_info(\"{$idx->name}\")"))
                ->sortBy('seqno')
                ->pluck('name')
                ->filter()
                ->all();

            if (empty($idxCols)) {
                continue;
            }

            $idxSql = implode(', ', array_map(fn ($c) => "`{$c}`", $idxCols));
            $prefix = ((int) $idx->unique === 1) ? 'UNIQUE KEY' : 'KEY';
            $defs[] = "  {$prefix} `{$idx->name}` ({$idxSql})";
        }

        foreach ($foreignKeys as $i => $fk) {
            $onDelete = strtoupper((string) ($fk->on_delete ?: 'NO ACTION'));
            $onUpdate = strtoupper((string) ($fk->on_update ?: 'NO ACTION'));
            $fkName = "fk_{$table}_{$fk->from}_{$i}";
            $defs[] = "  CONSTRAINT `{$fkName}` FOREIGN KEY (`{$fk->from}`) REFERENCES `{$fk->table}` (`{$fk->to}`) ON DELETE {$onDelete} ON UPDATE {$onUpdate}";
        }

        return "CREATE TABLE `{$table}` (\n" . implode(",\n", $defs) . "\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
    }

    private function mapColumnType(string $sqliteType, bool $isIntPk, bool $isFk): string
    {
        $t = strtolower(trim($sqliteType));

        if ($isIntPk) {
            return 'BIGINT UNSIGNED';
        }

        if ($t === 'tinyint(1)' || str_contains($t, 'bool')) {
            return 'TINYINT(1)';
        }

        if (str_contains($t, 'int')) {
            return $isFk ? 'BIGINT UNSIGNED' : 'BIGINT';
        }

        if (str_contains($t, 'datetime') || str_contains($t, 'timestamp')) {
            return 'DATETIME';
        }

        if ($t === 'date') {
            return 'DATE';
        }

        if (str_contains($t, 'double') || str_contains($t, 'float') || str_contains($t, 'real')) {
            return 'DOUBLE';
        }

        if (str_contains($t, 'blob')) {
            return 'LONGBLOB';
        }

        if (str_contains($t, 'text') || str_contains($t, 'clob')) {
            return 'LONGTEXT';
        }

        if (preg_match('/varchar\((\d+)\)/', $t, $m)) {
            $len = min((int) $m[1], 255);

            return "VARCHAR({$len})";
        }

        return 'VARCHAR(255)';
    }

    private function mapDefaultValue(string $default, string $mysqlType): string
    {
        $trimmed = trim($default);

        if (strcasecmp($trimmed, 'NULL') === 0) {
            return 'NULL';
        }

        if (strcasecmp($trimmed, 'CURRENT_TIMESTAMP') === 0) {
            return 'CURRENT_TIMESTAMP';
        }

        if (str_starts_with($mysqlType, 'TINYINT(1)')) {
            $unquoted = trim($trimmed, "'\"");

            return ($unquoted === '1' || strcasecmp($unquoted, 'true') === 0) ? '1' : '0';
        }

        if (preg_match('/^-?\d+(\.\d+)?$/', trim($trimmed, "'\"")) && (str_contains($mysqlType, 'INT') || $mysqlType === 'DOUBLE')) {
            return trim($trimmed, "'\"");
        }

        $unquoted = trim($trimmed, "'");

        return $this->formatSqlValue($unquoted);
    }

    private function formatSqlValue(mixed $value): string
    {
        if ($value === null) {
            return 'NULL';
        }

        if (is_bool($value)) {
            return $value ? '1' : '0';
        }

        if (is_int($value) || is_float($value)) {
            return (string) $value;
        }

        $str = (string) $value;
        $escaped = strtr($str, [
            "\\" => "\\\\",
            "\0" => "\\0",
            "\n" => "\\n",
            "\r" => "\\r",
            "'" => "\\'",
            "\x1a" => "\\Z",
        ]);

        return "'{$escaped}'";
    }
}
