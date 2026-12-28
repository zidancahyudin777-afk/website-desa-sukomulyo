<?php

namespace App\Support;

/**
 * Daftar kategori resmi terpusat per modul konten.
 * Menjaga keselarasan nilai kolom `kategori` di Admin dengan filter publik.
 */
class KategoriKonten
{
    public const GALERI = [
        ['slug' => 'pemerintahan-desa', 'label' => 'Pemerintahan Desa'],
        ['slug' => 'kegiatan-masyarakat', 'label' => 'Kegiatan Masyarakat'],
        ['slug' => 'pembangunan-desa', 'label' => 'Pembangunan Desa'],
        ['slug' => 'sosial-dan-budaya', 'label' => 'Sosial dan Budaya'],
    ];

    public const WISATA = [
        ['slug' => 'alam', 'label' => 'Wisata Alam', 'filter_label' => 'Wisata Alam'],
        ['slug' => 'edukasi', 'label' => 'Wisata Edukasi', 'filter_label' => 'Wisata Edukasi'],
        ['slug' => 'budaya', 'label' => 'Wisata Budaya', 'filter_label' => 'Wisata Budaya'],
    ];

    public const UMKM = [
        ['slug' => 'kuliner', 'label' => 'Kuliner & Olahan Pangan', 'filter_label' => 'Kuliner & Olahan'],
        ['slug' => 'pertanian', 'label' => 'Hasil Pertanian & Perkebunan', 'filter_label' => 'Hasil Pertanian'],
        ['slug' => 'kerajinan', 'label' => 'Kerajinan & Jasa', 'filter_label' => 'Kerajinan & Jasa'],
    ];

    public const KARYA_WARGA = [
        ['slug' => 'seni-budaya', 'label' => 'Seni & Budaya', 'filter_label' => 'Seni & Budaya'],
        ['slug' => 'inovasi', 'label' => 'Inovasi & Teknologi Tepat Guna', 'filter_label' => 'Inovasi Warga'],
        ['slug' => 'kerajinan', 'label' => 'Kriya & Kerajinan', 'filter_label' => 'Kriya & Kerajinan'],
    ];

    public const LABEL_MODUL = [
        'berita' => 'Berita',
        'galeri' => 'Dokumentasi Galeri',
        'wisata' => 'Destinasi Wisata',
        'umkm' => 'UMKM',
        'karya-warga' => 'Karya Warga',
        'hero' => 'Gambar Hero',
    ];

    /**
     * Label manusiawi dari slug modul konten untuk pesan sukses/notifikasi.
     */
    public static function labelModul(string $slug): string
    {
        return self::LABEL_MODUL[$slug] ?? ucwords(str_replace(['-', '_'], ' ', $slug));
    }

    /**
     * Pesan sukses terstandar untuk aksi tambah/perbarui/hapus modul konten.
     */
    public static function pesanSukses(string $slug, string $aksi): string
    {
        return 'Data ' . self::labelModul($slug) . ' berhasil ' . $aksi . '.';
    }

    /**
     * Daftar label kategori untuk dropdown Admin.
     *
     * @return list<string>
     */
    public static function labels(string $modul): array
    {
        $items = match ($modul) {
            'galeri' => self::GALERI,
            'wisata' => self::WISATA,
            'umkm' => self::UMKM,
            'karya-warga' => self::KARYA_WARGA,
            default => [],
        };

        return array_column($items, 'label');
    }

    /**
     * Daftar opsi filter publik (termasuk "Semua").
     *
     * @return list<array{slug: string, label: string}>
     */
    public static function filterPublik(string $modul): array
    {
        $items = match ($modul) {
            'galeri' => self::GALERI,
            'wisata' => self::WISATA,
            'umkm' => self::UMKM,
            'karya-warga' => self::KARYA_WARGA,
            default => [],
        };

        $result = [['slug' => 'all', 'label' => 'Semua']];
        foreach ($items as $item) {
            $result[] = [
                'slug' => $item['slug'],
                'label' => $item['filter_label'] ?? $item['label'],
            ];
        }

        return $result;
    }
}
