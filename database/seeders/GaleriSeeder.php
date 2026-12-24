<?php

namespace Database\Seeders;

use App\Models\Galeri;
use App\Support\KontenPublik;
use Illuminate\Database\Seeder;

class GaleriSeeder extends Seeder
{
    public function run(): void
    {
        $files = glob(public_path('images/berita/*.{jpg,jpeg,png,webp}'), GLOB_BRACE) ?: [];

        $photoIndexMap = [0, 5, 2, 4, 1, 3];

        foreach (KontenPublik::galeri() as $index => $item) {
            $photoIndex = $photoIndexMap[$index] ?? $index;

            Galeri::updateOrCreate(
                ['judul' => $item['judul']],
                [
                    'deskripsi' => $item['keterangan'],
                    'gambar' => isset($files[$photoIndex]) ? basename($files[$photoIndex]) : '',
                    'kategori' => $item['kategori_label'],
                    'urutan' => $index + 1,
                    'is_demo' => false,
                    'is_published' => true,
                ]
            );
        }
    }
}
