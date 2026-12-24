<?php

namespace Database\Seeders;

use App\Models\Berita;
use App\Support\KontenPublik;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BeritaSeeder extends Seeder
{
    public function run(): void
    {
        $files = glob(public_path('images/berita/*.{jpg,jpeg,png,webp}'), GLOB_BRACE) ?: [];

        foreach (KontenPublik::berita() as $index => $item) {
            Berita::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'judul' => $item['judul'],
                    'kategori' => $item['kategori'],
                    'excerpt' => $item['ringkasan'],
                    'konten' => implode("\n\n", $item['isi']),
                    'gambar' => isset($files[$index]) ? 'images/berita/' . basename($files[$index]) : null,
                    'penulis' => $item['penulis'] ?? null,
                    'sumber' => $item['sumber'] ?? null,
                    'catatan_resmi' => $item['catatan_resmi'] ?? null,
                    'published_at' => now()->subDays($index),
                    'is_demo' => false,
                    'is_published' => true,
                    'is_utama' => (bool) ($item['is_utama'] ?? false),
                ]
            );
        }

        $pengumumanList = [
            [
                'kode' => 'INFO-01',
                'judul' => 'Persyaratan Pengajuan Surat Keterangan melalui Layanan E-Surat Desa',
                'ringkasan' => 'Warga pemohon Surat Keterangan Usaha (SKU), SKTM, Domisili, maupun Pengantar SKCK diharapkan menyiapkan salinan/foto KTP dan Kartu Keluarga (KK) yang jelas.',
            ],
            [
                'kode' => 'INFO-02',
                'judul' => 'Pemutakhiran Data Profil, Sejarah Resmi, dan Struktur Organisasi Desa Suko Mulyo',
                'ringkasan' => 'Informasi sejarah desa (4 Oktober 1982 – 2024), Visi-Misi "SUKO MULYO MANTAP", dan susunan perangkat desa telah diperbarui pada halaman Profil Desa.',
            ],
            [
                'kode' => 'INFO-03',
                'judul' => 'Pemanfaatan Kanal Pengaduan Warga (E-Lapor) Secara Bertanggung Jawab',
                'ringkasan' => 'Masyarakat dapat menyampaikan saran pembangunan maupun laporan kondisi lingkungan disertai lokasi kejadian dan memantau tindak lanjutnya menggunakan nomor tiket.',
            ],
        ];

        foreach ($pengumumanList as $idx => $edaran) {
            Berita::updateOrCreate(
                ['slug' => Str::slug($edaran['kode'] . '-' . $edaran['judul'])],
                [
                    'judul' => $edaran['judul'],
                    'kategori' => 'Pengumuman',
                    'excerpt' => $edaran['ringkasan'],
                    'konten' => $edaran['ringkasan'],
                    'gambar' => null,
                    'penulis' => 'Pemerintah Desa Suko Mulyo',
                    'sumber' => $edaran['kode'],
                    'catatan_resmi' => 'Edaran resmi kategori Pengumuman Pemerintah Desa Suko Mulyo.',
                    'published_at' => now()->subDays(10 + $idx),
                    'is_demo' => false,
                    'is_published' => true,
                    'is_utama' => false,
                ]
            );
        }
    }
}
