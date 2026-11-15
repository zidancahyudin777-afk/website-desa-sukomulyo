@php
    /* 1. Periksa aset foto dokumentasi asli di public/images/berita/ dan folder terkait */
    $beritaImageFiles = glob(public_path('images/berita/*.{jpg,jpeg,png,webp}'), GLOB_BRACE) ?: [];
    $allPublicImages = glob(public_path('images/*/*.{jpg,jpeg,png,webp}'), GLOB_BRACE) ?: [];

    $getBeritaPhoto = function (int $index) use ($beritaImageFiles): ?string {
        return isset($beritaImageFiles[$index])
            ? asset('images/berita/' . basename($beritaImageFiles[$index]))
            : null;
    };

    /* Generator SVG Data URI untuk placeholder pratinjau (mendukung penuh <img> & Lightbox) */
    $makeSvgPlaceholder = function (string $kicker, string $title, string $subtitle = 'Pemerintah Desa Suko Mulyo • Kec. Sepaku', string $bg = '#193B65'): string {
        $safeKicker = htmlspecialchars($kicker, ENT_QUOTES, 'UTF-8');
        $safeTitle = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
        $safeSub = htmlspecialchars($subtitle, ENT_QUOTES, 'UTF-8');
        $svg = "<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 800 500'>"
            . "<rect width='800' height='500' fill='{$bg}'/>"
            . "<path d='M0 390 Q220 340 440 380 T800 355 L800 500 L0 500 Z' fill='#143052' opacity='0.65'/>"
            . "<polygon points='710,50 760,100 710,150 660,100' fill='none' stroke='#C6A45A' stroke-width='2' opacity='0.35'/>"
            . "<polygon points='710,72 738,100 710,128 682,100' fill='none' stroke='#EAF4FC' stroke-width='1.5' opacity='0.25'/>"
            . "<rect x='56' y='88' width='64' height='4' fill='#C6A45A'/>"
            . "<rect x='56' y='112' width='190' height='28' rx='4' fill='#FEF9EC'/>"
            . "<text x='70' y='131' fill='#8A6116' font-family='sans-serif' font-size='13' font-weight='bold' letter-spacing='1'>DEMO • PRATINJAU</text>"
            . "<text x='56' y='182' fill='#C6A45A' font-family='sans-serif' font-size='14' font-weight='bold' letter-spacing='1.5'>{$safeKicker}</text>"
            . "<text x='56' y='230' fill='#FFFFFF' font-family='Georgia, serif' font-size='28' font-weight='bold'>{$safeTitle}</text>"
            . "<text x='56' y='275' fill='#DCE9F5' font-family='sans-serif' font-size='16'>{$safeSub}</text>"
            . "<text x='56' y='440' fill='#BFD2E6' font-family='sans-serif' font-size='13'>Menunggu unggahan foto dokumentasi resmi di public/images/berita/</text>"
            . "</svg>";

        return 'data:image/svg+xml;utf8,' . rawurlencode($svg);
    };

    /* Daftar Kategori Resmi sesuai spesifikasi Tahap 4 */
    $kategoriBeritaList = [
        ['slug' => 'all', 'label' => 'Semua'],
        ['slug' => 'pemerintahan', 'label' => 'Pemerintahan'],
        ['slug' => 'pembangunan', 'label' => 'Pembangunan'],
        ['slug' => 'kegiatan-masyarakat', 'label' => 'Kegiatan Masyarakat'],
        ['slug' => 'sosial-dan-budaya', 'label' => 'Sosial dan Budaya'],
        ['slug' => 'pengumuman', 'label' => 'Pengumuman'],
    ];

    /*
     * Kumpulan Artikel Berita (Contoh Pratinjau Berlabel DEMO)
     * Catatan: Tidak mengarang tanggal, nama pejabat, atau peristiwa fiktif sebagai berita resmi.
     * Fakta yang dikutip hanya mengacu pada dokumen profil/sejarah resmi atau penjelasan fitur portal.
     */
    $daftarBerita = $daftarBerita ?? [
        [
            'slug' => 'pengenalan-portal-informasi-dan-layanan-desa-suko-mulyo',
            'judul' => 'Pengenalan Portal Informasi Publik dan Layanan Administrasi Desa Suko Mulyo',
            'kategori' => 'Pemerintahan',
            'kategori_slug' => 'pemerintahan',
            'tanggal' => 'Contoh Publikasi (DEMO)',
            'is_demo' => true,
            'is_utama' => true,
            'penulis' => 'Pengelola Sistem Informasi Desa Suko Mulyo',
            'sumber' => 'Dokumentasi Pratinjau Portal Pemerintah Desa Suko Mulyo',
            'gambar' => $getBeritaPhoto(0) ?? $makeSvgPlaceholder('PEMERINTAHAN DESA', 'Portal Informasi & Layanan Publik', 'Desa Suko Mulyo • Kecamatan Sepaku, Kab. Penajam Paser Utara'),
            'has_real_photo' => $getBeritaPhoto(0) !== null,
            'ringkasan' => 'Contoh tampilan berita utama (DEMO) pada portal resmi Pemerintah Desa Suko Mulyo sebagai media keterbukaan informasi pemerintahan, pembangunan, dan pelayanan masyarakat di Kecamatan Sepaku.',
            'isi' => [
                'Artikel ini merupakan contoh pratinjau (DEMO) untuk memperlihatkan tata letak halaman detail berita pada Website Resmi Pemerintah Desa Suko Mulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, Provinsi Kalimantan Timur.',
                'Melalui halaman Berita dan Informasi ini, Pemerintah Desa Suko Mulyo menyediakan ruang publikasi resmi yang mencakup kegiatan penyelenggaraan pemerintahan desa, perkembangan pembangunan infrastruktur, kegiatan kemasyarakatan, pelestarian sosial budaya, hingga pengumuman edaran bagi warga.',
                'Seluruh berita resmi nantinya akan dipublikasikan setelah melalui proses verifikasi dokumentasi dan arsip oleh perangkat desa yang berwenang, sejalan dengan visi "SUKO MULYO MANTAP" (Mandiri, Amanah, Nyaman, Transparan, Agamis, dan Profesional).',
            ],
            'catatan_resmi' => 'Konten ini berstatus DEMO (Contoh Pratinjau Struktur Halaman). Berita resmi kegiatan Pemerintah Desa Suko Mulyo akan ditampilkan sesuai rilis dokumentasi kantor desa.',
        ],
        [
            'slug' => 'informasi-perencanaan-dan-transparansi-pembangunan-desa',
            'judul' => 'Format Publikasi Transparansi Pelaksanaan Pembangunan Lingkungan Desa',
            'kategori' => 'Pembangunan',
            'kategori_slug' => 'pembangunan',
            'tanggal' => 'Contoh Publikasi (DEMO)',
            'is_demo' => true,
            'is_utama' => false,
            'penulis' => 'Tim Pelaksana & Perencanaan Desa (Pratinjau)',
            'sumber' => 'Contoh Format Liputan Pembangunan Desa',
            'gambar' => $getBeritaPhoto(1) ?? $makeSvgPlaceholder('PEMBANGUNAN DESA', 'Transparansi Program Pembangunan', 'Wilayah Dusun I, Dusun II, dan Dusun III Desa Suko Mulyo', '#1D4472'),
            'has_real_photo' => $getBeritaPhoto(1) !== null,
            'ringkasan' => 'Contoh kartu berita kategori Pembangunan (DEMO) yang dirancang untuk memuat laporan kemajuan infrastruktur, fasilitas umum, dan penataan lingkungan di wilayah Dusun I, Dusun II, dan Dusun III.',
            'isi' => [
                'Halaman ini adalah contoh pratinjau (DEMO) untuk kategori berita Pembangunan Desa. Pada implementasi operasional, bagian ini digunakan untuk menyampaikan informasi perencanaan, pelaksanaan, serta realisasi kegiatan pembangunan fisik maupun pemberdayaan di Desa Suko Mulyo.',
                'Setiap artikel pembangunan dapat memuat rincian lokasi kegiatan di wilayah Dusun I, Dusun II, maupun Dusun III, tahapan pengerjaan, serta dokumentasi foto lapangan yang terverifikasi.',
                'Penyajian informasi secara terbuka ini mendukung misi Pemerintah Desa Suko Mulyo dalam mewujudkan tata kelola pemerintahan yang amanah, transparan, dan profesional.',
            ],
            'catatan_resmi' => 'Artikel ini adalah contoh tata letak kategori Pembangunan (DEMO) dan bukan laporan proyek fiktif.',
        ],
        [
            'slug' => 'dokumentasi-kegiatan-gotong-royong-dan-partisipasi-warga',
            'judul' => 'Ruang Publikasi Kegiatan Kemasyarakatan dan Partisipasi Warga Dusun',
            'kategori' => 'Kegiatan Masyarakat',
            'kategori_slug' => 'kegiatan-masyarakat',
            'tanggal' => 'Contoh Publikasi (DEMO)',
            'is_demo' => true,
            'is_utama' => false,
            'penulis' => 'Redaksi Informasi Kemasyarakatan (Pratinjau)',
            'sumber' => 'Contoh Format Liputan Kegiatan Masyarakat',
            'gambar' => $getBeritaPhoto(2) ?? $makeSvgPlaceholder('KEGIATAN MASYARAKAT', 'Partisipasi & Gotong Royong Warga', 'Koordinasi Kewilayahan Dusun & RT Desa Suko Mulyo', '#193B65'),
            'has_real_photo' => $getBeritaPhoto(2) !== null,
            'ringkasan' => 'Contoh kartu berita kategori Kegiatan Masyarakat (DEMO) untuk mendokumentasikan agenda gotong royong, pembinaan PKK, posyandu, dan aktivitas warga di lingkungan Desa Suko Mulyo.',
            'isi' => [
                'Artikel pratinjau (DEMO) ini mewakili kategori Kegiatan Masyarakat pada portal Pemerintah Desa Suko Mulyo.',
                'Kategori ini disiapkan bagi publikasi dokumentasi kegiatan warga bersama lembaga kemasyarakatan desa, seperti kerja bakti kebersihan lingkungan, kegiatan pemberdayaan kesejahteraan keluarga (PKK), pelayanan kesehatan posyandu, serta kegiatan kepemudaan.',
                'Apabila foto dokumentasi asli telah diunggah ke folder aset desa, gambar pratinjau ini akan otomatis digantikan oleh dokumentasi kegiatan yang sebenarnya.',
            ],
            'catatan_resmi' => 'Artikel ini berstatus DEMO (Contoh Struktur Berita Kegiatan Masyarakat).',
        ],
        [
            'slug' => 'pelestarian-nilai-sosial-keagamaan-dan-hari-jadi-desa-suko-mulyo',
            'judul' => 'Jejak Sejarah 4 Oktober 1982 dan Penguatan Nilai Sosial Budaya Masyarakat',
            'kategori' => 'Sosial dan Budaya',
            'kategori_slug' => 'sosial-dan-budaya',
            'tanggal' => 'Contoh Publikasi (DEMO)',
            'is_demo' => true,
            'is_utama' => false,
            'penulis' => 'Arsip Sejarah & Sosial Budaya Desa Suko Mulyo',
            'sumber' => 'Buku Sejarah Desa Suko Mulyo (4 Oktober 2024)',
            'gambar' => $getBeritaPhoto(3) ?? $makeSvgPlaceholder('SOSIAL DAN BUDAYA', 'Hari Jadi 4 Oktober & Nilai Budaya', 'Semangat Kebersamaan Masyarakat Desa Suko Mulyo', '#153256'),
            'has_real_photo' => $getBeritaPhoto(3) !== null,
            'ringkasan' => 'Contoh artikel kategori Sosial dan Budaya (DEMO) yang merangkum nilai historis penetapan 4 Oktober sebagai Hari Jadi Desa Suko Mulyo serta pembinaan kehidupan sosial keagamaan masyarakat.',
            'isi' => [
                'Berdasarkan dokumen resmi Sejarah Desa Suko Mulyo (4 Oktober 2024), tanggal 4 Oktober ditetapkan sebagai Hari Jadi Desa Suko Mulyo melalui Musyawarah Desa pada 1 Februari 2024 yang dipimpin oleh Kepala Desa Bapak H. Mustain B., S.Pd.I, merujuk pada kedatangan pertama warga transmigran asal Kabupaten Ponorogo di Desa Semoi 3 pada 4 Oktober 1982.',
                'Nama "Suko Mulyo" yang ditetapkan sejak musyawarah warga tahun 1998 dan dikukuhkan melalui SK Gubernur Kalimantan Timur Nomor 10 Tahun 1999 berasal dari Bahasa Jawa—"Suko" (Suka) dan "Mulyo" (Mulya)—yang melambangkan cita-cita kehidupan masyarakat yang sejahtera dan makmur.',
                'Kategori berita Sosial dan Budaya ini disiapkan untuk memuat liputan peringatan hari besar keagamaan, pelestarian seni budaya, serta kegiatan sosial kemasyarakatan di Desa Suko Mulyo.',
            ],
            'catatan_resmi' => 'Fakta sejarah mengacu pada dokumen resmi Sejarah Desa Suko Mulyo (4 Oktober 2024); format artikel berstatus DEMO.',
        ],
        [
            'slug' => 'pemberitahuan-panduan-pengajuan-layanan-administrasi-daring',
            'judul' => 'Panduan Kelengkapan Berkas Pengajuan Surat Pengantar Administrasi Desa',
            'kategori' => 'Pengumuman',
            'kategori_slug' => 'pengumuman',
            'tanggal' => 'Contoh Publikasi (DEMO)',
            'is_demo' => true,
            'is_utama' => false,
            'penulis' => 'Pelayanan Administrasi Terpadu Desa Suko Mulyo',
            'sumber' => 'Contoh Format Pengumuman Pelayanan',
            'gambar' => $getBeritaPhoto(4) ?? $makeSvgPlaceholder('PENGUMUMAN RESMI', 'Panduan Layanan Administrasi Desa', 'Persyaratan KTP, KK, dan Pengantar Pelayanan', '#1D4472'),
            'has_real_photo' => $getBeritaPhoto(4) !== null,
            'ringkasan' => 'Contoh kartu kategori Pengumuman (DEMO) mengenai informasi persyaratan dokumen administrasi kependudukan seperti KTP, Kartu Keluarga, dan alur layanan E-Surat desa.',
            'isi' => [
                'Halaman ini menampilkan contoh pengumuman layanan masyarakat (DEMO) pada portal Pemerintah Desa Suko Mulyo.',
                'Masyarakat yang hendak mengajukan permohonan surat pengantar melalui kanal E-Surat maupun pelayanan tatap muka di Kantor Kepala Desa Suko Mulyo diimbau menyiapkan dokumen dasar berupa Kartu Tanda Penduduk (KTP) dan Kartu Keluarga (KK) yang masih berlaku.',
                'Pengumuman resmi terkait jadwal pelayanan, undangan musyawarah desa, maupun edaran pemerintah daerah akan dipublikasikan pada bagian Pengumuman Resmi setelah diterbitkan oleh Pemerintah Desa.',
            ],
            'catatan_resmi' => 'Pengumuman ini merupakan contoh pratinjau (DEMO) untuk kategori Pengumuman Resmi.',
        ],
        [
            'slug' => 'sinergi-kelembagaan-dan-pelayanan-kewilayahan-dusun',
            'judul' => 'Koordinasi Penyelenggaraan Pemerintahan dan Pelayanan Kewilayahan Dusun',
            'kategori' => 'Pemerintahan',
            'kategori_slug' => 'pemerintahan',
            'tanggal' => 'Contoh Publikasi (DEMO)',
            'is_demo' => true,
            'is_utama' => false,
            'penulis' => 'Sekretariat Pemerintah Desa Suko Mulyo',
            'sumber' => 'Struktur Organisasi dan Tata Kerja (SOTK) Desa Suko Mulyo',
            'gambar' => $getBeritaPhoto(5) ?? $makeSvgPlaceholder('TATA KELOLA DESA', 'Sinergi Perangkat & Kewilayahan', 'Sekretariat, Pelaksana Teknis, dan Kepala Dusun I–III', '#193B65'),
            'has_real_photo' => $getBeritaPhoto(5) !== null,
            'ringkasan' => 'Contoh artikel kategori Pemerintahan (DEMO) mengenai peran unsur Sekretariat Desa, Pelaksana Teknis, dan Pelaksana Kewilayahan (Dusun I, II, dan III) dalam melayani masyarakat.',
            'isi' => [
                'Penyelenggaraan pemerintahan di Desa Suko Mulyo dilaksanakan secara terpadu di bawah kepemimpinan Kepala Desa Bapak Mustain B., S.Pd.I bersama Sekretaris Desa Bapak Aries Eko Prasetyo, didukung oleh unsur Kepala Urusan (Kaur), Kepala Seksi (Kasi), beserta staf dan Kepala Dusun I, II, dan III.',
                'Melalui pembagian tugas yang jelas sesuai Struktur Organisasi dan Tata Kerja (SOTK), pelayanan administrasi surat-menyurat, tata kelola keuangan, perencanaan program, hingga pembinaan wilayah dusun dapat berjalan secara tertib dan akuntabel.',
                'Artikel ini ditampilkan sebagai contoh publikasi (DEMO) pada kategori Pemerintahan Desa.',
            ],
            'catatan_resmi' => 'Nama jabatan dan perangkat desa mengacu pada data resmi SOTK Pemerintah Desa Suko Mulyo; artikel ini berstatus DEMO.',
        ],
    ];

    /* Daftar Pengumuman Resmi Desa (Bagian Khusus Pengumuman pada Halaman Berita) */
    $daftarPengumumanResmi = $daftarPengumumanResmi ?? [
        [
            'kode' => 'DEMO-01',
            'kategori' => 'Layanan Administrasi',
            'status' => 'DEMO • Contoh Edaran',
            'judul' => 'Persyaratan Pengajuan Surat Keterangan melalui Layanan E-Surat Desa',
            'ringkasan' => 'Warga pemohon Surat Keterangan Usaha (SKU), SKTM, Domisili, maupun Pengantar SKCK diharapkan menyiapkan salinan/foto KTP dan Kartu Keluarga (KK) yang jelas.',
            'slug' => 'pemberitahuan-panduan-pengajuan-layanan-administrasi-daring',
        ],
        [
            'kode' => 'DEMO-02',
            'kategori' => 'Informasi Pemerintahan',
            'status' => 'DEMO • Contoh Edaran',
            'judul' => 'Pemutakhiran Data Profil, Sejarah Resmi, dan Struktur Organisasi Desa Suko Mulyo',
            'ringkasan' => 'Informasi sejarah desa (4 Oktober 1982 – 2024), Visi-Misi "SUKO MULYO MANTAP", dan susunan perangkat desa telah diperbarui pada halaman Profil Desa.',
            'slug' => 'pengenalan-portal-informasi-dan-layanan-desa-suko-mulyo',
        ],
        [
            'kode' => 'DEMO-03',
            'kategori' => 'Aspirasi Masyarakat',
            'status' => 'DEMO • Contoh Edaran',
            'judul' => 'Pemanfaatan Kanal Pengaduan Warga (E-Lapor) Secara Bertanggung Jawab',
            'ringkasan' => 'Masyarakat dapat menyampaikan saran pembangunan maupun laporan kondisi lingkungan disertai lokasi kejadian dan memantau tindak lanjutnya menggunakan nomor tiket.',
            'slug' => 'pengenalan-portal-informasi-dan-layanan-desa-suko-mulyo',
        ],
    ];

    /* Daftar Dokumentasi Galeri Kegiatan Desa (Untuk halaman /galeri) */
    $daftarGaleri = $daftarGaleri ?? [
        [
            'id' => 'galeri-pemerintahan-1',
            'kategori_slug' => 'pemerintahan',
            'kategori_label' => 'Pemerintahan Desa',
            'judul' => 'Dokumentasi Tata Kelola & Pelayanan Kantor Kepala Desa Suko Mulyo',
            'keterangan' => 'Contoh slot dokumentasi kegiatan rapat koordinasi perangkat desa, musyawarah desa, dan pelayanan administrasi warga di Kantor Desa Suko Mulyo.',
            'status' => 'DEMO • Pratinjau Dokumentasi',
            'gambar' => $getBeritaPhoto(0) ?? $makeSvgPlaceholder('GALERI PEMERINTAHAN DESA', 'Kegiatan Pemerintahan & Musyawarah', 'Dokumentasi Kantor Kepala Desa Suko Mulyo • Kec. Sepaku', '#193B65'),
            'is_real_photo' => $getBeritaPhoto(0) !== null,
        ],
        [
            'id' => 'galeri-pemerintahan-2',
            'kategori_slug' => 'pemerintahan',
            'kategori_label' => 'Pemerintahan Desa',
            'judul' => 'Koordinasi Perangkat Desa & Pelaksana Kewilayahan Dusun I, II, dan III',
            'keterangan' => 'Contoh slot dokumentasi sinergi Sekretariat Desa, Kepala Seksi, Kepala Urusan, serta Kepala Dusun di lingkungan Pemerintah Desa Suko Mulyo.',
            'status' => 'DEMO • Pratinjau Dokumentasi',
            'gambar' => $getBeritaPhoto(5) ?? $makeSvgPlaceholder('GALERI PEMERINTAHAN DESA', 'Sinergi Perangkat & Kepala Dusun', 'Struktur Organisasi dan Tata Kerja Pemerintah Desa Suko Mulyo', '#153256'),
            'is_real_photo' => $getBeritaPhoto(5) !== null,
        ],
        [
            'id' => 'galeri-masyarakat-1',
            'kategori_slug' => 'kegiatan-masyarakat',
            'kategori_label' => 'Kegiatan Masyarakat',
            'judul' => 'Kegiatan Gotong Royong & Kebersihan Lingkungan Warga',
            'keterangan' => 'Contoh slot dokumentasi kerja bakti masyarakat, pemeliharaan fasilitas lingkungan RT/Dusun, dan partisipasi warga Desa Suko Mulyo.',
            'status' => 'DEMO • Pratinjau Dokumentasi',
            'gambar' => $getBeritaPhoto(2) ?? $makeSvgPlaceholder('GALERI KEGIATAN MASYARAKAT', 'Gotong Royong & Partisipasi Warga', 'Lingkungan Permukiman Warga Desa Suko Mulyo', '#1D4472'),
            'is_real_photo' => $getBeritaPhoto(2) !== null,
        ],
        [
            'id' => 'galeri-masyarakat-2',
            'kategori_slug' => 'kegiatan-masyarakat',
            'kategori_label' => 'Kegiatan Masyarakat',
            'judul' => 'Pembinaan Pemberdayaan Kesejahteraan Keluarga (PKK) & Posyandu',
            'keterangan' => 'Contoh slot dokumentasi kegiatan pemberdayaan perempuan, layanan kesehatan masyarakat desa, serta pembinaan keluarga sejahtera.',
            'status' => 'DEMO • Pratinjau Dokumentasi',
            'gambar' => $getBeritaPhoto(4) ?? $makeSvgPlaceholder('GALERI KEGIATAN MASYARAKAT', 'Pemberdayaan Warga, PKK & Posyandu', 'Program Kesehatan & Kesejahteraan Masyarakat Desa', '#193B65'),
            'is_real_photo' => $getBeritaPhoto(4) !== null,
        ],
        [
            'id' => 'galeri-pembangunan-1',
            'kategori_slug' => 'pembangunan',
            'kategori_label' => 'Pembangunan Desa',
            'judul' => 'Dokumentasi Penataan Infrastruktur & Sarana Umum Desa',
            'keterangan' => 'Contoh slot dokumentasi perkembangan pembangunan sarana prasarana lingkungan di wilayah Dusun I, Dusun II, dan Dusun III.',
            'status' => 'DEMO • Pratinjau Dokumentasi',
            'gambar' => $getBeritaPhoto(1) ?? $makeSvgPlaceholder('GALERI PEMBANGUNAN DESA', 'Infrastruktur & Sarana Prasarana', 'Pembangunan Lingkungan Wilayah Desa Suko Mulyo', '#143052'),
            'is_real_photo' => $getBeritaPhoto(1) !== null,
        ],
        [
            'id' => 'galeri-sosial-budaya-1',
            'kategori_slug' => 'sosial-dan-budaya',
            'kategori_label' => 'Sosial dan Budaya',
            'judul' => 'Peringatan Hari Jadi Desa Suko Mulyo (4 Oktober) & Kegiatan Keagamaan',
            'keterangan' => 'Contoh slot dokumentasi pelestarian seni budaya, pengajian dan kegiatan keagamaan, serta peringatan Hari Jadi Desa Suko Mulyo.',
            'status' => 'DEMO • Pratinjau Dokumentasi',
            'gambar' => $getBeritaPhoto(3) ?? $makeSvgPlaceholder('GALERI SOSIAL & BUDAYA', 'Hari Jadi 4 Oktober & Kegiatan Sosial', 'Spiritualitas, Seni Budaya & Kebersamaan Masyarakat', '#1D4472'),
            'is_real_photo' => $getBeritaPhoto(3) !== null,
        ],
    ];
@endphp
