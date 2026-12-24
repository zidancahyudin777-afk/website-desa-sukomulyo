<?php

namespace Database\Seeders;

use App\Models\Umkm;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class UmkmSeeder extends Seeder
{
    public function run(): void
    {
        $files = glob(public_path('images/umkm/*.{jpg,jpeg,png,webp}'), GLOB_BRACE) ?: [];

        $items = [
            [
                'nama_usaha' => 'Produk Olahan Pangan Rumahan Warga',
                'kategori' => 'Kuliner & Olahan Pangan',
                'pemilik' => 'Pelaku Usaha Mikro Desa Suko Mulyo',
                'deskripsi' => 'Produk makanan ringan, olahan hasil kebun, dan kuliner khas usaha mikro warga Desa Suko Mulyo.',
            ],
            [
                'nama_usaha' => 'Komoditas Pertanian & Hasil Kebun Lokal',
                'kategori' => 'Hasil Pertanian & Perkebunan',
                'pemilik' => 'Kelompok Tani Desa Suko Mulyo',
                'deskripsi' => 'Hasil panen sayuran, buah, serta komoditas perkebunan masyarakat Desa Suko Mulyo.',
            ],
            [
                'nama_usaha' => 'Usaha Kerajinan Tangan & Jasa Masyarakat',
                'kategori' => 'Kerajinan & Jasa',
                'pemilik' => 'Pengrajin & Pelaku Jasa Warga',
                'deskripsi' => 'Produk kerajinan tangan, jahit, serta layanan jasa usaha mandiri warga Desa Suko Mulyo.',
            ],
        ];

        foreach ($items as $index => $item) {
            Umkm::updateOrCreate(
                ['slug' => Str::slug($item['nama_usaha'])],
                [
                    'nama_usaha' => $item['nama_usaha'],
                    'pemilik' => $item['pemilik'],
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
