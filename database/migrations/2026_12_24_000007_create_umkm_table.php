<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('umkm', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nama_usaha');
            $table->string('pemilik')->nullable();
            $table->text('deskripsi');
            $table->string('gambar')->nullable();
            $table->string('kategori')->nullable();
            $table->string('kontak')->nullable();
            $table->string('alamat')->nullable();
            $table->boolean('is_demo')->default(false);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('umkm');
    }
};
