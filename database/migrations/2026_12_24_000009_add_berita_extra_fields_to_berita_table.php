<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('berita', function (Blueprint $table) {
            $table->boolean('is_utama')->default(false)->after('is_published');
            $table->string('penulis')->nullable()->after('user_id');
            $table->string('sumber')->nullable()->after('penulis');
            $table->text('catatan_resmi')->nullable()->after('konten');
        });
    }

    public function down(): void
    {
        Schema::table('berita', function (Blueprint $table) {
            $table->dropColumn(['is_utama', 'penulis', 'sumber', 'catatan_resmi']);
        });
    }
};
