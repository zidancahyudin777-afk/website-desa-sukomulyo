<?php

namespace Database\Seeders;

use App\Models\Wisata;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class WisataSeeder extends Seeder
{
    public function run(): void
    {
        $files = glob(public_path('images/wisata/*.{jpg,jpeg,png,webp}'), GLOB_BRACE) ?: [];

        $items = [
            [
                'nama' => 'Potensi Ruang Terbuka Hijau & Lingkungan Asri',
                'kategori' => 'Wisata Alam',
                'alamat' => 'Wilayah Desa Suko Mulyo, Kec. Sepaku',
                'deskripsi' => 'Dokumentasi daya tarik wisata alam, kawasan hijau, serta pemandangan lingkungan asri di Desa Suko Mulyo.',
            ],
            [
                'nama' => 'Kawasan Pertanian & Edukasi Lingkungan Masyarakat',
                'kategori' => 'Wisata Edukasi',
                'alamat' => 'Wilayah Dusun I – III Desa Suko Mulyo',
                'deskripsi' => 'Potensi agrowisata, edukasi pertanian warga, dan kegiatan kunjungan belajar masyarakat di Desa Suko Mulyo.',
            ],
            [
                'nama' => 'Ruang Kegiatan Sosial, Seni, dan Tradisi Desa',
                'kategori' => 'Wisata Budaya',
                'alamat' => 'Desa Suko Mulyo, Kec. Sepaku',
                'deskripsi' => 'Agenda budaya tahunan, peringatan Hari Jadi Desa, serta kegiatan seni tradisional masyarakat Desa Suko Mulyo.',
            ],
        ];

        foreach ($items as $index => $item) {
            Wisata::updateOrCreate(
                ['slug' => Str::slug($item['nama'])],
                [
                    'nama' => $item['nama'],
                    'deskripsi' => $item['deskripsi'],
                    'gambar' => isset($files[$index]) ? basename($files[$index]) : null,
                    'alamat' => $item['alamat'],
                    'kategori' => $item['kategori'],
                    'is_demo' => false,
                    'is_published' => true,
                ]
            );
        }
    }
}
