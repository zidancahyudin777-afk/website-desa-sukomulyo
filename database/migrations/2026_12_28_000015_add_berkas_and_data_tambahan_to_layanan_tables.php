<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('permohonan_surat', function (Blueprint $table) {
            if (! Schema::hasColumn('permohonan_surat', 'ktp_path')) {
                $table->string('ktp_path')->nullable()->after('keperluan');
            }
            if (! Schema::hasColumn('permohonan_surat', 'kk_path')) {
                $table->string('kk_path')->nullable()->after('ktp_path');
            }
            if (! Schema::hasColumn('permohonan_surat', 'data_tambahan')) {
                $table->json('data_tambahan')->nullable()->after('kk_path');
            }
        });

        Schema::table('pengaduan_warga', function (Blueprint $table) {
            if (! Schema::hasColumn('pengaduan_warga', 'lampiran_path')) {
                $table->string('lampiran_path')->nullable()->after('isi_laporan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('permohonan_surat', function (Blueprint $table) {
            $cols = array_filter(
                ['ktp_path', 'kk_path', 'data_tambahan'],
                fn (string $col) => Schema::hasColumn('permohonan_surat', $col)
            );
            if ($cols !== []) {
                $table->dropColumn($cols);
            }
        });

        Schema::table('pengaduan_warga', function (Blueprint $table) {
            if (Schema::hasColumn('pengaduan_warga', 'lampiran_path')) {
                $table->dropColumn('lampiran_path');
            }
        });
    }
};
