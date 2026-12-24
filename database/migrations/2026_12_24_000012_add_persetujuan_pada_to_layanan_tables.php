<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('permohonan_surat', function (Blueprint $table) {
            $table->text('nik_encrypted')->nullable()->change();
            $table->string('nik_hash', 64)->nullable()->change();
            $table->text('no_hp_encrypted')->nullable()->change();
            $table->timestamp('persetujuan_pada')->nullable()->after('ip_hash');
        });

        Schema::table('pengaduan_warga', function (Blueprint $table) {
            $table->text('kontak_encrypted')->nullable()->change();
            $table->timestamp('persetujuan_pada')->nullable()->after('ip_hash');
        });
    }

    public function down(): void
    {
        Schema::table('permohonan_surat', function (Blueprint $table) {
            $table->dropColumn('persetujuan_pada');
        });

        Schema::table('pengaduan_warga', function (Blueprint $table) {
            $table->dropColumn('persetujuan_pada');
        });
    }
};
