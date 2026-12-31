<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PengaduanWarga;
use App\Models\PermohonanSurat;
use App\Support\AuditLogger;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BerkasController extends Controller
{
    public function unduh(string $modul, int $id, string $kolom)
    {
        if (! in_array($modul, ['surat', 'lapor'], true)) {
            abort(404);
        }

        if ($modul === 'surat') {
            $allowedKolom = array_keys(config('surat.berkas_labels', ['ktp' => 'KTP', 'kk' => 'KK']));
            if (! in_array($kolom, $allowedKolom, true)) {
                abort(404);
            }

            $record = PermohonanSurat::findOrFail($id);
            $path = $record->berkasPath($kolom);
            $kode = $record->kode_referensi;
            $prefix = strtoupper($kolom);
        } else {
            if ($kolom !== 'lampiran') {
                abort(404);
            }

            $record = PengaduanWarga::findOrFail($id);
            $path = $record->lampiran_path;
            $kode = $record->nomor_tiket;
            $prefix = 'LAMPIRAN';
        }

        $relativePath = $this->validasiPathRelatif($path);
        if ($relativePath === null) {
            abort(404);
        }

        $disk = Storage::disk('private');
        if (! $disk->exists($relativePath)) {
            abort(404);
        }

        $rootReal = realpath($disk->path(''));
        $fileReal = realpath($disk->path($relativePath));
        if ($rootReal === false || $fileReal === false || ! str_starts_with($fileReal, $rootReal . DIRECTORY_SEPARATOR)) {
            abort(403);
        }

        $ext = strtolower(pathinfo($relativePath, PATHINFO_EXTENSION)) ?: 'bin';
        $namaUnduhan = Str::slug($prefix . '-' . $kode) . '.' . $ext;

        AuditLogger::catat('unduh_berkas', $record, "Mengunduh berkas {$prefix} untuk {$kode}");

        return $disk->download($relativePath, $namaUnduhan);
    }

    private function validasiPathRelatif(?string $path): ?string
    {
        $clean = trim((string) $path);
        if ($clean === '') {
            return null;
        }

        if (
            str_contains($clean, '..') ||
            str_contains($clean, '\\') ||
            str_contains($clean, "\0") ||
            str_starts_with($clean, '/')
        ) {
            abort(403);
        }

        return $clean;
    }
}
