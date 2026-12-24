<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['berita', 'galeri', 'wisata', 'umkm', 'karya_warga'] as $table) {
            DB::table($table)->update(['is_demo' => false]);
        }
    }

    public function down(): void
    {
        // Tidak mengembalikan flag demo secara otomatis.
    }
};
