<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Hapus data pengumuman lama berawalan slug demo- agar digantikan INFO-01..03 yang bersih.
        DB::table('berita')->where('slug', 'like', 'demo-%')->delete();
    }

    public function down(): void
    {
        // Tidak ada rollback untuk pembersihan teks demo.
    }
};
