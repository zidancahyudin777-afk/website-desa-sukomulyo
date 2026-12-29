<?php

namespace App\Support;

/**
 * Sumber data & helper terpusat untuk modul Berita, Pengumuman, dan Galeri.
 */
class KontenPublik
{
    public const PER_HALAMAN = 6;

    public static function kategori(): array
    {
        return [
            ['slug' => 'all', 'label' => 'Semua'],
            ['slug' => 'pemerintahan', 'label' => 'Pemerintahan'],
            ['slug' => 'pembangunan', 'label' => 'Pembangunan'],
            ['slug' => 'kegiatan-masyarakat', 'label' => 'Kegiatan Masyarakat'],
            ['slug' => 'sosial-dan-budaya', 'label' => 'Sosial dan Budaya'],
            ['slug' => 'pengumuman', 'label' => 'Pengumuman'],
        ];
    }

    public static function slugKategori(): array
    {
        return array_column(self::kategori(), 'slug');
    }

    public static function fotoAsli(): bool
    {
        return count(self::fileFoto()) > 0;
    }

    private static function fileFoto(): array
    {
        return glob(public_path('images/berita/*.{jpg,jpeg,png,webp}'), GLOB_BRACE) ?: [];
    }

    public static function foto(int $index): ?string
    {
        $files = self::fileFoto();

        return isset($files[$index]) ? asset('images/berita/' . basename($files[$index])) : null;
    }

    public static function placeholder(string $kicker = '', string $title = '', string $subtitle = '', string $bg = '#F5F9FD'): string
    {
        $svg = "<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 800 500'>"
            . "<rect width='800' height='500' fill='#F5F9FD'/>"
            . "<path d='M0 390 Q220 350 440 385 T800 365' fill='none' stroke='#E2E8F0' stroke-width='1.5'/>"
            . "<path d='M0 420 Q240 385 480 415 T800 395' fill='none' stroke='#193B65' stroke-width='1' opacity='0.08'/>"
            . "<circle cx='660' cy='110' r='56' fill='none' stroke='#193B65' stroke-width='1' opacity='0.08'/>"
            . "<g transform='translate(376,226)' fill='none' stroke='#193B65' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' opacity='0.28'>"
            . "<rect x='4' y='8' width='40' height='32' rx='4'/>"
            . "<circle cx='16' cy='20' r='3'/>"
            . "<path d='M44 32 L33 21 L18 36'/>"
            . "</g>"
            . "</svg>";

        return 'data:image/svg+xml;utf8,' . rawurlencode($svg);
    }

    public static function berita(): array
    {
        return [
            [
                'slug' => 'pengenalan-portal-informasi-dan-layanan-desa-suko-mulyo',
                'judul' => 'Pengenalan Portal Informasi Publik dan Layanan Administrasi Desa Sukomulyo',
                'kategori' => 'Pemerintahan',
                'kategori_slug' => 'pemerintahan',
                'tanggal' => 'Publikasi Resmi',
                'is_demo' => false,
                'is_utama' => true,
                'penulis' => 'Pengelola Sistem Informasi Desa Sukomulyo',
                'sumber' => 'Portal Resmi Pemerintah Desa Sukomulyo',
                'gambar' => self::foto(0) ?? self::placeholder(),
                'has_real_photo' => self::foto(0) !== null,
                'ringkasan' => 'Portal resmi Pemerintah Desa Sukomulyo sebagai media keterbukaan informasi pemerintahan, pembangunan, dan pelayanan masyarakat di Kecamatan Sepaku.',
                'isi' => [
                    'Portal informasi ini merupakan media resmi Pemerintah Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, Provinsi Kalimantan Timur.',
                    'Melalui halaman Berita dan Informasi ini, Pemerintah Desa Sukomulyo menyediakan ruang publikasi resmi yang mencakup kegiatan penyelenggaraan pemerintahan desa, perkembangan pembangunan infrastruktur, kegiatan kemasyarakatan, pelestarian sosial budaya, hingga pengumuman edaran bagi warga.',
                    'Seluruh berita resmi dipublikasikan setelah melalui proses verifikasi dokumentasi oleh perangkat desa yang berwenang, sejalan dengan visi "SUKOMULYO MANTAP" (Mandiri, Amanah, Nyaman, Transparan, Agamis, dan Profesional).',
                ],
                'catatan_resmi' => 'Publikasi resmi Pemerintah Desa Sukomulyo, Kecamatan Sepaku.',
            ],
            [
                'slug' => 'informasi-perencanaan-dan-transparansi-pembangunan-desa',
                'judul' => 'Publikasi Transparansi Pelaksanaan Pembangunan Lingkungan Desa',
                'kategori' => 'Pembangunan',
                'kategori_slug' => 'pembangunan',
                'tanggal' => 'Publikasi Resmi',
                'is_demo' => false,
                'is_utama' => false,
                'penulis' => 'Tim Pelaksana & Perencanaan Desa',
                'sumber' => 'Sekretariat Pembangunan Desa Sukomulyo',
                'gambar' => self::foto(1) ?? self::placeholder(),
                'has_real_photo' => self::foto(1) !== null,
                'ringkasan' => 'Informasi perencanaan, pelaksanaan pembangunan infrastruktur, fasilitas umum, dan penataan lingkungan di wilayah Dusun I, Dusun II, dan Dusun III.',
                'isi' => [
                    'Bagian ini menyajikan informasi perencanaan, pelaksanaan, serta realisasi kegiatan pembangunan fisik maupun pemberdayaan masyarakat di Desa Sukomulyo.',
                    'Setiap laporan pembangunan memuat rincian lokasi kegiatan di wilayah Dusun I, Dusun II, maupun Dusun III, tahapan pengerjaan, serta dokumentasi lapangan yang terverifikasi.',
                    'Penyajian informasi secara terbuka ini mendukung misi Pemerintah Desa Sukomulyo dalam mewujudkan tata kelola pemerintahan yang amanah, transparan, dan profesional.',
                ],
                'catatan_resmi' => 'Informasi kegiatan pembangunan wilayah Desa Sukomulyo.',
            ],
            [
                'slug' => 'dokumentasi-kegiatan-gotong-royong-dan-partisipasi-warga',
                'judul' => 'Ruang Publikasi Kegiatan Kemasyarakatan dan Partisipasi Warga Dusun',
                'kategori' => 'Kegiatan Masyarakat',
                'kategori_slug' => 'kegiatan-masyarakat',
                'tanggal' => 'Publikasi Resmi',
                'is_demo' => false,
                'is_utama' => false,
                'penulis' => 'Redaksi Informasi Kemasyarakatan',
                'sumber' => 'Pemerintah Desa Sukomulyo',
                'gambar' => self::foto(2) ?? self::placeholder(),
                'has_real_photo' => self::foto(2) !== null,
                'ringkasan' => 'Dokumentasi agenda gotong royong, pembinaan PKK, posyandu, dan aktivitas warga di lingkungan Desa Sukomulyo.',
                'isi' => [
                    'Kategori Kegiatan Masyarakat memuat informasi aktivitas warga bersama lembaga kemasyarakatan di Desa Sukomulyo.',
                    'Publikasi mencakup kegiatan kerja bakti kebersihan lingkungan, pemberdayaan kesejahteraan keluarga (PKK), pelayanan kesehatan posyandu, serta kegiatan kepemudaan.',
                    'Informasi dan dokumentasi kegiatan diperbarui secara berkala oleh pengelola informasi desa.',
                ],
                'catatan_resmi' => 'Dokumentasi kegiatan kemasyarakatan Desa Sukomulyo.',
            ],
            [
                'slug' => 'pelestarian-nilai-sosial-keagamaan-dan-hari-jadi-desa-suko-mulyo',
                'judul' => 'Jejak Sejarah 4 Oktober 1982 dan Penguatan Nilai Sosial Budaya Masyarakat',
                'kategori' => 'Sosial dan Budaya',
                'kategori_slug' => 'sosial-dan-budaya',
                'tanggal' => 'Publikasi Resmi',
                'is_demo' => false,
                'is_utama' => false,
                'penulis' => 'Arsip Sejarah & Sosial Budaya Desa Sukomulyo',
                'sumber' => 'Buku Sejarah Desa Sukomulyo (4 Oktober 2024)',
                'gambar' => self::foto(3) ?? self::placeholder(),
                'has_real_photo' => self::foto(3) !== null,
                'ringkasan' => 'Rangkuman nilai historis penetapan 4 Oktober sebagai Hari Jadi Desa Sukomulyo serta pembinaan kehidupan sosial keagamaan masyarakat.',
                'isi' => [
                    'Berdasarkan dokumen resmi Sejarah Desa Sukomulyo (4 Oktober 2024), tanggal 4 Oktober ditetapkan sebagai Hari Jadi Desa Sukomulyo melalui Musyawarah Desa pada 1 Februari 2024 yang dipimpin oleh Kepala Desa Bapak H. Mustain B., S.Pd.I, merujuk pada kedatangan pertama warga transmigran asal Kabupaten Ponorogo di Desa Semoi 3 pada 4 Oktober 1982.',
                    'Nama "Sukomulyo" yang ditetapkan sejak musyawarah warga tahun 1998 dan dikukuhkan melalui SK Gubernur Kalimantan Timur Nomor 10 Tahun 1999 berasal dari Bahasa Jawa—"Suko" (Suka) dan "Mulyo" (Mulya)—yang melambangkan cita-cita kehidupan masyarakat yang sejahtera dan makmur.',
                    'Kategori berita Sosial dan Budaya memuat liputan peringatan hari besar keagamaan, pelestarian seni budaya, serta kegiatan sosial kemasyarakatan di Desa Sukomulyo.',
                ],
                'catatan_resmi' => 'Mengacu pada dokumen resmi Sejarah Desa Sukomulyo (4 Oktober 2024).',
            ],
            [
                'slug' => 'pemberitahuan-panduan-pengajuan-layanan-administrasi-daring',
                'judul' => 'Panduan Kelengkapan Berkas Pengajuan Surat Pengantar Administrasi Desa',
                'kategori' => 'Pengumuman',
                'kategori_slug' => 'pengumuman',
                'tanggal' => 'Publikasi Resmi',
                'is_demo' => false,
                'is_utama' => false,
                'penulis' => 'Pelayanan Administrasi Terpadu Desa Sukomulyo',
                'sumber' => 'Kantor Kepala Desa Sukomulyo',
                'gambar' => self::foto(4) ?? self::placeholder(),
                'has_real_photo' => self::foto(4) !== null,
                'ringkasan' => 'Informasi persyaratan dokumen administrasi kependudukan seperti KTP, Kartu Keluarga, dan alur layanan E-Surat desa.',
                'isi' => [
                    'Masyarakat yang hendak mengajukan permohonan surat pengantar melalui kanal E-Surat maupun pelayanan tatap muka di Kantor Kepala Desa Sukomulyo diimbau menyiapkan dokumen dasar berupa Kartu Tanda Penduduk (KTP) dan Kartu Keluarga (KK) yang masih berlaku.',
                    'Pengajuan melalui layanan E-Surat akan diverifikasi oleh perangkat desa pada jam kerja operasional kantor desa.',
                    'Pengumuman resmi terkait jadwal pelayanan, undangan musyawarah desa, maupun edaran pemerintah daerah dipublikasikan pada bagian Pengumuman Resmi.',
                ],
                'catatan_resmi' => 'Panduan resmi pelayanan administrasi Desa Sukomulyo.',
            ],
            [
                'slug' => 'sinergi-kelembagaan-dan-pelayanan-kewilayahan-dusun',
                'judul' => 'Koordinasi Penyelenggaraan Pemerintahan dan Pelayanan Kewilayahan Dusun',
                'kategori' => 'Pemerintahan',
                'kategori_slug' => 'pemerintahan',
                'tanggal' => 'Publikasi Resmi',
                'is_demo' => false,
                'is_utama' => false,
                'penulis' => 'Sekretariat Pemerintah Desa Sukomulyo',
                'sumber' => 'Struktur Organisasi dan Tata Kerja (SOTK) Desa Sukomulyo',
                'gambar' => self::foto(5) ?? self::placeholder(),
                'has_real_photo' => self::foto(5) !== null,
                'ringkasan' => 'Peran unsur Sekretariat Desa, Pelaksana Teknis, dan Pelaksana Kewilayahan (Dusun I, II, dan III) dalam melayani masyarakat.',
                'isi' => [
                    'Penyelenggaraan pemerintahan di Desa Sukomulyo dilaksanakan secara terpadu di bawah kepemimpinan Kepala Desa Bapak Mustain B., S.Pd.I bersama Sekretaris Desa Bapak Aries Eko Prasetyo, didukung oleh unsur Kepala Urusan (Kaur), Kepala Seksi (Kasi), beserta staf dan Kepala Dusun I, II, dan III.',
                    'Melalui pembagian tugas yang jelas sesuai Struktur Organisasi dan Tata Kerja (SOTK), pelayanan administrasi surat-menyurat, tata kelola keuangan, perencanaan program, hingga pembinaan wilayah dusun dapat berjalan secara tertib dan akuntabel.',
                ],
                'catatan_resmi' => 'Mengacu pada data resmi SOTK Pemerintah Desa Sukomulyo.',
            ],
        ];
    }

    public static function pengumuman(): array
    {
        $items = \App\Models\Berita::published()
            ->where('kategori', 'Pengumuman')
            ->take(3)
            ->get();

        return $items->values()->map(function (\App\Models\Berita $item, int $index) {
            $kode = $item->getRawOriginal('sumber') ?: ('INFO-' . str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT));

            return [
                'kode' => $kode,
                'kategori' => $item->kategori ?? 'Pengumuman',
                'status' => 'Edaran Resmi',
                'judul' => $item->judul,
                'ringkasan' => $item->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($item->konten), 160),
                'slug' => $item->slug,
            ];
        })->all();
    }

    public static function galeri(): array
    {
        return [
            [
                'id' => 'galeri-pemerintahan-1',
                'kategori_slug' => 'pemerintahan',
                'kategori_label' => 'Pemerintahan Desa',
                'judul' => 'Dokumentasi Tata Kelola & Pelayanan Kantor Kepala Desa Sukomulyo',
                'keterangan' => 'Dokumentasi kegiatan rapat koordinasi perangkat desa, musyawarah desa, dan pelayanan administrasi warga di Kantor Desa Sukomulyo.',
                'status' => 'Dokumentasi Resmi',
                'gambar' => self::foto(0) ?? self::placeholder(),
                'is_real_photo' => self::foto(0) !== null,
            ],
            [
                'id' => 'galeri-pemerintahan-2',
                'kategori_slug' => 'pemerintahan',
                'kategori_label' => 'Pemerintahan Desa',
                'judul' => 'Koordinasi Perangkat Desa & Pelaksana Kewilayahan Dusun I, II, dan III',
                'keterangan' => 'Dokumentasi sinergi Sekretariat Desa, Kepala Seksi, Kepala Urusan, serta Kepala Dusun di lingkungan Pemerintah Desa Sukomulyo.',
                'status' => 'Dokumentasi Resmi',
                'gambar' => self::foto(5) ?? self::placeholder(),
                'is_real_photo' => self::foto(5) !== null,
            ],
            [
                'id' => 'galeri-masyarakat-1',
                'kategori_slug' => 'kegiatan-masyarakat',
                'kategori_label' => 'Kegiatan Masyarakat',
                'judul' => 'Kegiatan Gotong Royong & Kebersihan Lingkungan Warga',
                'keterangan' => 'Dokumentasi kerja bakti masyarakat, pemeliharaan fasilitas lingkungan RT/Dusun, dan partisipasi warga Desa Sukomulyo.',
                'status' => 'Dokumentasi Resmi',
                'gambar' => self::foto(2) ?? self::placeholder(),
                'is_real_photo' => self::foto(2) !== null,
            ],
            [
                'id' => 'galeri-masyarakat-2',
                'kategori_slug' => 'kegiatan-masyarakat',
                'kategori_label' => 'Kegiatan Masyarakat',
                'judul' => 'Pembinaan Pemberdayaan Kesejahteraan Keluarga (PKK) & Posyandu',
                'keterangan' => 'Dokumentasi kegiatan pemberdayaan perempuan, layanan kesehatan masyarakat desa, serta pembinaan keluarga sejahtera.',
                'status' => 'Dokumentasi Resmi',
                'gambar' => self::foto(4) ?? self::placeholder(),
                'is_real_photo' => self::foto(4) !== null,
            ],
            [
                'id' => 'galeri-pembangunan-1',
                'kategori_slug' => 'pembangunan',
                'kategori_label' => 'Pembangunan Desa',
                'judul' => 'Dokumentasi Penataan Infrastruktur & Sarana Umum Desa',
                'keterangan' => 'Dokumentasi perkembangan pembangunan sarana prasarana lingkungan di wilayah Dusun I, Dusun II, dan Dusun III.',
                'status' => 'Dokumentasi Resmi',
                'gambar' => self::foto(1) ?? self::placeholder(),
                'is_real_photo' => self::foto(1) !== null,
            ],
            [
                'id' => 'galeri-sosial-budaya-1',
                'kategori_slug' => 'sosial-dan-budaya',
                'kategori_label' => 'Sosial dan Budaya',
                'judul' => 'Peringatan Hari Jadi Desa Sukomulyo (4 Oktober) & Kegiatan Keagamaan',
                'keterangan' => 'Dokumentasi pelestarian seni budaya, pengajian dan kegiatan keagamaan, serta peringatan Hari Jadi Desa Sukomulyo.',
                'status' => 'Dokumentasi Resmi',
                'gambar' => self::foto(3) ?? self::placeholder(),
                'is_real_photo' => self::foto(3) !== null,
            ],
        ];
    }
}
