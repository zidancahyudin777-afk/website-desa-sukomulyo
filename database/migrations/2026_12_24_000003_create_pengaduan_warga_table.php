<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaduan_warga', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_tiket', 32)->unique();
            $table->string('kategori_laporan', 40);
            $table->string('judul_laporan', 150);
            $table->string('lokasi', 180);
            $table->text('isi_laporan');
            $table->string('nama_pelapor', 100);
            $table->text('kontak_encrypted');
            $table->string('status', 24)->default('diterima')->index();
            $table->text('tanggapan_admin')->nullable();
            $table->string('ip_hash', 64)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaduan_warga');
    }
};
