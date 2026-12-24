<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permohonan_surat', function (Blueprint $table) {
            $table->id();
            $table->string('kode_referensi', 32)->unique();
            $table->string('jenis_surat', 32);
            $table->string('nama_lengkap', 120);
            $table->text('nik_encrypted');
            $table->string('nik_hash', 64)->index();
            $table->text('no_hp_encrypted');
            $table->string('dusun', 32);
            $table->string('alamat', 255);
            $table->text('keperluan');
            $table->string('status', 24)->default('menunggu')->index();
            $table->text('catatan_petugas')->nullable();
            $table->string('ip_hash', 64)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permohonan_surat');
    }
};
