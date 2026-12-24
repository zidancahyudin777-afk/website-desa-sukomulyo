<?php

namespace Database\Seeders;

use App\Models\KaryaWarga;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class KaryaWargaSeeder extends Seeder
{
    public function run(): void
    {
        $files = glob(public_path('images/karya-warga/*.{jpg,jpeg,png,webp}'), GLOB_BRACE) ?: [];

        $items = [
            [
                'judul' => 'Kesenian Daerah & Kreasi Budaya Masyarakat',
                'kategori' => 'Seni & Budaya',
                'pembuat' => 'Kelompok Seni Desa Suko Mulyo',
                'deskripsi' => 'Dokumentasi pentas seni, tari, musik tradisional, dan kegiatan pelestarian budaya di Desa Suko Mulyo.',
            ],
            [
                'judul' => 'Gagasan Inovatif & Pengelolaan Lingkungan Warga',
                'kategori' => 'Inovasi & Teknologi Tepat Guna',
                'pembuat' => 'Inovator & Karang Taruna Desa',
                'deskripsi' => 'Publikasi inovasi pemuda, karang taruna, dan teknologi tepat guna di tingkat dusun Desa Suko Mulyo.',
            ],
            [
                'judul' => 'Karya Kriya & Produk Kreatif Komunitas Desa',
                'kategori' => 'Kriya & Kerajinan',
                'pembuat' => 'Komunitas Kreatif Desa Suko Mulyo',
                'deskripsi' => 'Karya kerajinan tangan, daur ulang kreatif, dan produk kreatif komunitas warga Desa Suko Mulyo.',
            ],
        ];

        foreach ($items as $index => $item) {
            KaryaWarga::updateOrCreate(
                ['slug' => Str::slug($item['judul'])],
                [
                    'judul' => $item['judul'],
                    'pembuat' => $item['pembuat'],
                    'deskripsi' => $item['deskripsi'],
                    'gambar' => isset($files[$index]) ? basename($files[$index]) : null,
                    'kategori' => $item['kategori'],
                    'is_demo' => false,
                    'is_published' => true,
                ]
            );
        }
    }
}
