<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('permohonan_surat', function (Blueprint $table) {
            if (! Schema::hasColumn('permohonan_surat', 'warga_id')) {
                $table->unsignedBigInteger('warga_id')->nullable()->after('id');
                $table->index('warga_id', 'permohonan_surat_warga_id_index');
            }
        });

        Schema::table('pengaduan_warga', function (Blueprint $table) {
            if (! Schema::hasColumn('pengaduan_warga', 'warga_id')) {
                $table->unsignedBigInteger('warga_id')->nullable()->after('id');
                $table->index('warga_id', 'pengaduan_warga_warga_id_index');
            }
        });
    }

    public function down(): void
    {
        Schema::table('permohonan_surat', function (Blueprint $table) {
            if (Schema::hasColumn('permohonan_surat', 'warga_id')) {
                $table->dropIndex('permohonan_surat_warga_id_index');
                $table->dropColumn('warga_id');
            }
        });

        Schema::table('pengaduan_warga', function (Blueprint $table) {
            if (Schema::hasColumn('pengaduan_warga', 'warga_id')) {
                $table->dropIndex('pengaduan_warga_warga_id_index');
                $table->dropColumn('warga_id');
            }
        });
    }
};
