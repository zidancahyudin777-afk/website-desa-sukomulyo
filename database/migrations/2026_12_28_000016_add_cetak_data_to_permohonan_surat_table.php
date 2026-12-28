<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('permohonan_surat', function (Blueprint $table) {
            if (! Schema::hasColumn('permohonan_surat', 'cetak_data')) {
                $table->longText('cetak_data')->nullable()->after('data_tambahan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('permohonan_surat', function (Blueprint $table) {
            if (Schema::hasColumn('permohonan_surat', 'cetak_data')) {
                $table->dropColumn('cetak_data');
            }
        });
    }
};
