@extends('layouts.app')

@section('title', 'Profil Desa')
@section('meta_description', 'Profil resmi Pemerintah Desa Suko Mulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, Kalimantan Timur. Sejarah desa, visi dan misi SUKO MULYO MANTAP, struktur organisasi pemerintahan desa, data wilayah, dan peta lokasi.')

@php
    /* Periksa otomatis apakah terdapat foto asli kantor desa di public/images/profil/ */
    $profilFiles = glob(public_path('images/profil/*.{jpg,jpeg,png,webp}'), GLOB_BRACE) ?: [];
    $profilImage = count($profilFiles) ? asset('images/profil/' . basename($profilFiles[0])) : null;

    /* B. Data Visi & Misi Resmi Pemerintah Desa Suko Mulyo */
    $visiUtama = 'SUKO MULYO MANTAP';
    $visiPenjelasan = 'Mandiri, Amanah, Nyaman, Transparan, Agamis, dan Profesional';
    $akronimMantap = [
        ['huruf' => 'M', 'kata' => 'Mandiri', 'makna' => 'Kemandirian desa dan perekonomian kerakyatan'],
        ['huruf' => 'A', 'kata' => 'Amanah', 'makna' => 'Penyelenggaraan pemerintahan yang dapat dipercaya'],
        ['huruf' => 'N', 'kata' => 'Nyaman', 'makna' => 'Lingkungan usaha dan kehidupan warga yang kondusif'],
        ['huruf' => 'T', 'kata' => 'Transparan', 'makna' => 'Keterbukaan informasi dan akuntabilitas program desa'],
        ['huruf' => 'A', 'kata' => 'Agamis', 'makna' => 'Penguatan nilai keagamaan dan spiritualitas sosial'],
        ['huruf' => 'P', 'kata' => 'Profesional', 'makna' => 'Tata kelola pelayanan dan SDM yang berkompeten'],
    ];

    $misiDesa = $misiDesa ?? [
        'Memantapkan sistem pemerintahan desa secara amanah, transparan, dan profesional dalam menjalankan program pemerintah untuk membangun desa.',
        'Memantapkan sistem perekonomian kerakyatan untuk bersaing di dunia usaha dan dunia industri (DUDI) secara mandiri dan nyaman.',
        'Memantapkan sistem pemberdayaan sumber daya manusia (SDM) berkualitas dalam mengembangkan skill dan kemampuan untuk membawa perubahan dari sektor pembangunan, perekonomian, pendidikan, seni budaya, dan kesehatan yang profesional.',
        'Memantapkan sistem kelembagaan pemerintah desa dan keagamaan dalam membangun spiritualitas kehidupan sosial bermasyarakat.',
    ];

    /* C. Struktur Organisasi dan Tata Kerja (SOTK) Pemerintah Desa Suko Mulyo */
    $pimpinanDesa = [
        'kepala_desa' => [
            'jabatan' => 'Kepala Desa',
            'nama' => 'Mustain B., S.Pd.I',
            'keterangan' => 'Kepala Pemerintah Desa Suko Mulyo',
        ],
        'sekretaris_desa' => [
            'jabatan' => 'Sekretaris Desa',
            'nama' => 'Aries Eko Prasetyo',
            'keterangan' => 'Koordinator Sekretariat & Administrasi Pemerintahan Desa',
        ],
    ];

    /* Unsur Sekretariat Desa: Kepala Urusan (Kaur) beserta Staf */
    $unsurSekretariat = [
        [
            'jabatan' => 'Kaur TU dan Umum',
            'nama' => 'Wulan Sari, SE',
            'bidang' => 'Tata Usaha, Administrasi Surat & Umum',
            'staf_jabatan' => 'Staf Kaur TU dan Umum',
            'staf_nama' => 'Wifaul Hamida, S.Kom',
        ],
        [
            'jabatan' => 'Kaur Keuangan',
            'nama' => 'Defi Maya Oktasari, S.IP',
            'bidang' => 'Pengelolaan Keuangan & Penatausahaan APBDes',
            'staf_jabatan' => 'Staf Kaur Keuangan',
            'staf_nama' => 'Siti Safina',
        ],
        [
            'jabatan' => 'Kaur Perencanaan',
            'nama' => 'Lilik Uswatun Khasanah, SE',
            'bidang' => 'Perencanaan Program, RPJMDes & RKPDes',
            'staf_jabatan' => 'Staf Kaur Perencanaan',
            'staf_nama' => "Muhammad Syafi'i",
        ],
    ];

    /* Unsur Pelaksana Teknis: Kepala Seksi (Kasi) beserta Staf */
    $unsurPelaksanaTeknis = [
        [
            'jabatan' => 'Kasi Pemerintahan',
            'nama' => 'Supadi, A.Md',
            'bidang' => 'Tata Praja Pemerintahan, Kependudukan & Pertanahan',
            'staf_jabatan' => 'Staf Kasi Pemerintahan',
            'staf_nama' => 'Himmah Fikroni, ST',
        ],
        [
            'jabatan' => 'Kasi Kesejahteraan',
            'nama' => null,
            'bidang' => 'Pembangunan, Pemberdayaan & Kesejahteraan Masyarakat',
            'staf_jabatan' => 'Staf Kasi Kesejahteraan',
            'staf_nama' => 'Intan Rival Purnama',
        ],
        [
            'jabatan' => 'Kasi Pelayanan',
            'nama' => 'Suwanto',
            'bidang' => 'Pelayanan Administrasi Terpadu, Kemasyarakatan & Keagamaan',
            'staf_jabatan' => null,
            'staf_nama' => null,
        ],
    ];

    /* Unsur Pelaksana Kewilayahan: Kepala Dusun */
    $unsurKewilayahan = [
        [
            'jabatan' => 'Kepala Dusun I',
            'nama' => 'Anik Ekawati',
            'wilayah' => 'Pelaksana Kewilayahan Dusun I Desa Suko Mulyo',
        ],
        [
            'jabatan' => 'Kepala Dusun II',
            'nama' => 'Sunarto',
            'wilayah' => 'Pelaksana Kewilayahan Dusun II Desa Suko Mulyo',
        ],
        [
            'jabatan' => 'Kepala Dusun III',
            'nama' => 'Novi Andari',
            'wilayah' => 'Pelaksana Kewilayahan Dusun III Desa Suko Mulyo',
        ],
    ];

    /* Ringkasan Informasi Geografis & Demografi */
    $ringkasanWilayah = $ringkasanWilayah ?? [
        [
            'kategori' => 'Geografis Wilayah',
            'judul' => 'Luas Wilayah Desa',
            'nilai' => 'Menunggu Data Resmi',
            'keterangan' => 'Data luas keseluruhan wilayah daratan Desa Suko Mulyo (Ha / km²).',
        ],
        [
            'kategori' => 'Pembagian Administratif',
            'judul' => 'Satuan Dusun / RW & RT',
            'nilai' => '3 Dusun (Dusun I, II & III)',
            'keterangan' => 'Terdiri atas wilayah Dusun I, Dusun II, dan Dusun III di Desa Suko Mulyo.',
        ],
        [
            'kategori' => 'Demografi Penduduk',
            'judul' => 'Jumlah Penduduk',
            'nilai' => 'Menunggu Data Resmi',
            'keterangan' => 'Total warga terdaftar berdasarkan rekapitulasi kependudukan desa.',
        ],
        [
            'kategori' => 'Keluarga',
            'judul' => 'Jumlah Kepala Keluarga (KK)',
            'nilai' => 'Menunggu Data Resmi',
            'keterangan' => 'Total Kepala Keluarga yang tercatat dalam administrasi Desa Suko Mulyo.',
        ],
    ];
@endphp

@section('content')

    {{-- ================================================================
         1. PAGE HERO & BREADCRUMB
         ================================================================ --}}
    <x-page-header
        title="Profil Pemerintah Desa Suko Mulyo"
        lead="Informasi resmi mengenai sejarah desa (4 Oktober 1982 – sekarang), visi dan misi &ldquo;SUKO MULYO MANTAP&rdquo;, Struktur Organisasi dan Tata Kerja (SOTK) Pemerintah Desa, serta data wilayah di Kecamatan Sepaku, Kabupaten Penajam Paser Utara."
        :breadcrumbs="[['label' => 'Profil Desa']]"
    />

    {{-- Sub-navigasi Bagian Halaman --}}
    <nav class="desa-subnav" aria-label="Navigasi bagian profil desa">
        <div class="container">
            <ul class="desa-subnav-list">
                <li><a href="#sejarah" class="desa-subnav-link">Sejarah Desa</a></li>
                <li><a href="#visi-misi" class="desa-subnav-link">Visi &amp; Misi</a></li>
                <li><a href="#struktur-pemerintahan" class="desa-subnav-link">Struktur Pemerintahan</a></li>
                <li><a href="#data-wilayah" class="desa-subnav-link">Demografi &amp; Geografis</a></li>
                <li><a href="#peta-wilayah" class="desa-subnav-link">Peta Wilayah</a></li>
            </ul>
        </div>
    </nav>

    {{-- ================================================================
         2. SEJARAH SINGKAT DESA
         ================================================================ --}}
    <section id="sejarah" class="section-padding" aria-labelledby="sejarah-title">
        <div class="container">
            <div class="row g-4 g-lg-5 align-items-center">
                <div class="col-lg-7 desa-reveal">
                    <span class="editorial-eyebrow">Sejarah Singkat</span>
                    <h2 id="sejarah-title" class="editorial-title mb-3">Sejarah Desa Suko Mulyo</h2>
                    <p class="editorial-lead mb-3">
                        Desa Suko Mulyo merupakan desa yang berada di Kecamatan Sepaku, Kabupaten Penajam Paser Utara, Provinsi Kalimantan Timur. Desa ini memiliki sejarah yang berkaitan dengan perkembangan kawasan transmigrasi di wilayah Sepaku dan Semoi.
                    </p>
                    <p class="editorial-lead mb-0">
                        Desa Suko Mulyo sebelumnya dikenal dengan nama Desa Semoi III dan kemudian mengalami perubahan nama berdasarkan SK Gubernur Kalimantan Timur Nomor 10 Tahun 1999 tanggal 5 Maret 1999.
                    </p>
                </div>

                <div class="col-lg-5 desa-reveal">
                    <dl class="desa-history-facts mb-0">
                        <div class="desa-history-fact">
                            <dt>Nama Sebelumnya</dt>
                            <dd>Desa Semoi III</dd>
                        </div>
                        <div class="desa-history-fact">
                            <dt>Perubahan Nama</dt>
                            <dd>SK Gubernur Kalimantan Timur No. 10 Tahun 1999, 5 Maret 1999</dd>
                        </div>
                        <div class="desa-history-fact">
                            <dt>Hari Jadi Desa</dt>
                            <dd class="is-highlight">4 Oktober 1982</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </section>

    {{-- ================================================================
         3. VISI DAN MISI
         ================================================================ --}}
    <section id="visi-misi" class="section-padding bg-surface hairline-top hairline-bottom" aria-labelledby="visimisi-title">
        <div class="container">
            <div class="row g-4 align-items-end mb-5">
                <div class="col-lg-7">
                    <span class="editorial-eyebrow">Arah Pembangunan Desa</span>
                    <h2 id="visimisi-title" class="editorial-title mb-0">Visi dan Misi Pemerintah Desa Suko Mulyo</h2>
                </div>
                <div class="col-lg-5">
                    <p class="text-muted-gov mb-0">
                        Landasan penyelenggaraan pemerintahan, pembangunan perekonomian kerakyatan, pemberdayaan SDM, serta pembinaan kemasyarakatan Desa Suko Mulyo.
                    </p>
                </div>
            </div>

            <div class="row g-4 align-items-stretch">
                {{-- Kartu Visi: "SUKO MULYO MANTAP" --}}
                <div class="col-lg-5 desa-reveal">
                    <article class="desa-service-card">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <span class="desa-service-icon-box" aria-hidden="true">
                                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
                                    <path d="M8 11a3 3 0 1 1 0-6 3 3 0 0 1 0 6m0 1a4 4 0 1 0 0-8 4 4 0 0 0 0 8"/>
                                </svg>
                            </span>
                            <div>
                                <span class="desa-info-card-kicker mb-0">Visi Pemerintah Desa</span>
                                <h3 class="h4 mb-0">Visi Desa Suko Mulyo</h3>
                            </div>
                        </div>

                        <div class="p-3 p-md-4 rounded-2 bg-surface border mb-4 text-center">
                            <span class="small fw-bold text-uppercase text-primary d-block mb-1" style="letter-spacing: 0.08em;">Rumusan Visi</span>
                            <blockquote class="font-editorial h3 text-navy fw-bold mb-2">
                                &ldquo;{{ $visiUtama }}&rdquo;
                            </blockquote>
                            <p class="small fw-semibold text-muted-gov mb-0">
                                ({{ $visiPenjelasan }})
                            </p>
                        </div>

                        <span class="desa-info-card-kicker mb-2">Nilai Dasar &ldquo;MANTAP&rdquo;</span>
                        <div class="desa-visi-mantap-grid mb-3">
                            @foreach ($akronimMantap as $item)
                                <div class="desa-visi-pill">
                                    <span class="desa-visi-letter" aria-hidden="true">{{ $item['huruf'] }}</span>
                                    <div>
                                        <strong class="d-block small text-navy lh-sm">{{ $item['kata'] }}</strong>
                                        <span class="text-muted-gov" style="font-size: 0.74rem;">{{ $item['makna'] }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <p class="small text-muted-gov mb-0 mt-auto">
                            Sumber: Dokumen Resmi Visi dan Misi Pemerintah Desa Suko Mulyo.
                        </p>
                    </article>
                </div>

                {{-- Daftar 4 Butir Misi --}}
                <div class="col-lg-7 desa-reveal">
                    <article class="desa-service-card">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                            <div>
                                <span class="desa-info-card-kicker mb-0">Misi Pemerintah Desa</span>
                                <h3 class="h4 mb-0">4 Butir Misi Desa Suko Mulyo</h3>
                            </div>
                            <span class="desa-news-badge">4 Misi Utama</span>
                        </div>

                        <p class="small text-muted-gov mb-3">
                            Untuk mewujudkan visi <strong>&ldquo;SUKO MULYO MANTAP&rdquo;</strong>, Pemerintah Desa Suko Mulyo menetapkan empat misi strategis sebagai berikut:
                        </p>

                        <ol class="home-service-steps mb-0">
                            @foreach ($misiDesa as $misi)
                                <li>
                                    <strong>Misi {{ $loop->iteration }}</strong>
                                    <span class="text-dark" style="font-size: 0.92rem; line-height: 1.65;">{{ $misi }}</span>
                                </li>
                            @endforeach
                        </ol>
                    </article>
                </div>
            </div>
        </div>
    </section>

    {{-- ================================================================
         4. STRUKTUR PEMERINTAHAN DESA (BAGAN SOTK)
         ================================================================ --}}
    <section id="struktur-pemerintahan" class="section-padding" aria-labelledby="struktur-title">
        <div class="container">
            <div class="row g-4 align-items-end mb-5">
                <div class="col-lg-7">
                    <span class="editorial-eyebrow">Organisasi &amp; Tata Kerja (SOTK)</span>
                    <h2 id="struktur-title" class="editorial-title mb-0">Struktur Pemerintahan Desa Suko Mulyo</h2>
                </div>
                <div class="col-lg-5">
                    <p class="text-muted-gov mb-0">
                        Bagan Struktur Organisasi dan Tata Kerja Pemerintah Desa Suko Mulyo berdasarkan data resmi perangkat desa yang telah diverifikasi.
                    </p>
                </div>
            </div>

            {{-- Tingkat 1: Kepala Desa & Mitra Musyawarah (BPD) --}}
            <div class="row g-4 justify-content-center align-items-stretch mb-2">
                <div class="col-md-6 col-lg-5 desa-reveal">
                    <article class="desa-official-card desa-official-card--gold">
                        <span class="desa-official-avatar" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0"/><path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8m8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1"/>
                            </svg>
                        </span>
                        <div>
                            <span class="desa-official-role">{{ $pimpinanDesa['kepala_desa']['jabatan'] }}</span>
                            <h3 class="desa-official-name">{{ $pimpinanDesa['kepala_desa']['nama'] }}</h3>
                            <p class="desa-official-meta">{{ $pimpinanDesa['kepala_desa']['keterangan'] }}</p>
                        </div>
                    </article>
                </div>

                <div class="col-md-6 col-lg-5 desa-reveal">
                    <article class="desa-official-card">
                        <span class="desa-official-avatar" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M7 14s-1 0-1-1 1-4 5-4 5 3 5 4-1 1-1 1zm4-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6m-5.784 6A2.24 2.24 0 0 1 5 13c0-1.355.68-2.75 1.936-3.72A6.3 6.3 0 0 0 5 9c-4 0-5 3-5 4s1 1 1 1zM4.5 8a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5"/>
                            </svg>
                        </span>
                        <div>
                            <span class="desa-official-role">Badan Permusyawaratan Desa (BPD)</span>
                            <h3 class="desa-official-name">Lembaga Permusyawaratan Desa</h3>
                            <p class="desa-official-meta">Mitra kerja pemerintahan &amp; pengawasan desa</p>
                        </div>
                    </article>
                </div>
            </div>

            <div class="desa-sotk-connector d-none d-md-block" aria-hidden="true"></div>

            {{-- Tingkat 2: Sekretaris Desa --}}
            <div class="row g-4 justify-content-center mb-4">
                <div class="col-md-7 col-lg-5 desa-reveal">
                    <article class="desa-official-card desa-official-card--lead">
                        <span class="desa-official-avatar" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6m2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0m4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4m-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10s-3.516.68-4.168 1.332c-.678.678-.83 1.418-.832 1.664z"/>
                            </svg>
                        </span>
                        <div>
                            <span class="desa-official-role">{{ $pimpinanDesa['sekretaris_desa']['jabatan'] }}</span>
                            <h3 class="desa-official-name">{{ $pimpinanDesa['sekretaris_desa']['nama'] }}</h3>
                            <p class="desa-official-meta">{{ $pimpinanDesa['sekretaris_desa']['keterangan'] }}</p>
                        </div>
                    </article>
                </div>
            </div>

            {{-- Tingkat 3A: Unsur Sekretariat Desa (Kepala Urusan / Kaur & Staf Kaur) --}}
            <div class="desa-sotk-group mb-4 desa-reveal">
                <div class="desa-sotk-group-header flex-wrap">
                    <div>
                        <span class="desa-info-card-kicker mb-0">Unsur Sekretariat Desa</span>
                        <h3 class="h5 text-navy mb-0">Kepala Urusan (Kaur) &amp; Staf Sekretariat</h3>
                    </div>
                    <span class="desa-stat-status">Di Bawah Koordinasi Sekretaris Desa</span>
                </div>

                <div class="row g-3">
                    @foreach ($unsurSekretariat as $unit)
                        <div class="col-md-6 col-lg-4">
                            <article class="desa-sotk-unit">
                                <div>
                                    <div class="d-flex align-items-center gap-3 mb-2">
                                        <span class="desa-official-avatar" style="width: 48px; height: 48px;" aria-hidden="true">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                                                <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6m2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0m4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4m-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10s-3.516.68-4.168 1.332c-.678.678-.83 1.418-.832 1.664z"/>
                                            </svg>
                                        </span>
                                        <div>
                                            <span class="desa-official-role">{{ $unit['jabatan'] }}</span>
                                            <h4 class="desa-official-name mb-0">{{ $unit['nama'] }}</h4>
                                        </div>
                                    </div>
                                    <p class="desa-official-meta">{{ $unit['bidang'] }}</p>
                                </div>

                                @if ($unit['staf_nama'])
                                    <div class="desa-sotk-staff">
                                        <span class="desa-sotk-staff-avatar" aria-hidden="true">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                                <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6"/>
                                            </svg>
                                        </span>
                                        <div>
                                            <span class="d-block text-uppercase fw-bold text-primary" style="font-size: 0.68rem; letter-spacing: 0.04em;">
                                                {{ $unit['staf_jabatan'] }}
                                            </span>
                                            <strong class="small text-navy">{{ $unit['staf_nama'] }}</strong>
                                        </div>
                                    </div>
                                @endif
                            </article>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Tingkat 3B: Unsur Pelaksana Teknis (Kepala Seksi / Kasi & Staf Kasi) --}}
            <div class="desa-sotk-group mb-4 desa-reveal">
                <div class="desa-sotk-group-header flex-wrap">
                    <div>
                        <span class="desa-info-card-kicker mb-0">Unsur Pelaksana Teknis</span>
                        <h3 class="h5 text-navy mb-0">Kepala Seksi (Kasi) &amp; Staf Pelaksana Teknis</h3>
                    </div>
                    <span class="desa-stat-status">Pelaksana Operasional Pemerintahan &amp; Layanan</span>
                </div>

                <div class="row g-3">
                    @foreach ($unsurPelaksanaTeknis as $unit)
                        <div class="col-md-6 col-lg-4">
                            <article class="desa-sotk-unit">
                                <div>
                                    <div class="d-flex align-items-center gap-3 mb-2">
                                        <span class="desa-official-avatar" style="width: 48px; height: 48px;" aria-hidden="true">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                                                <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6m2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0m4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4m-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10s-3.516.68-4.168 1.332c-.678.678-.83 1.418-.832 1.664z"/>
                                            </svg>
                                        </span>
                                        <div>
                                            <span class="desa-official-role">{{ $unit['jabatan'] }}</span>
                                            @if ($unit['nama'])
                                                <h4 class="desa-official-name mb-0">{{ $unit['nama'] }}</h4>
                                            @else
                                                <h4 class="desa-official-name text-muted-gov mb-0">Jabatan {{ $unit['jabatan'] }}</h4>
                                                <span class="desa-stat-status mt-1">Nama Pejabat Belum Tercantum</span>
                                            @endif
                                        </div>
                                    </div>
                                    <p class="desa-official-meta">{{ $unit['bidang'] }}</p>
                                </div>

                                @if ($unit['staf_nama'])
                                    <div class="desa-sotk-staff">
                                        <span class="desa-sotk-staff-avatar" aria-hidden="true">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                                <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6"/>
                                            </svg>
                                        </span>
                                        <div>
                                            <span class="d-block text-uppercase fw-bold text-primary" style="font-size: 0.68rem; letter-spacing: 0.04em;">
                                                {{ $unit['staf_jabatan'] }}
                                            </span>
                                            <strong class="small text-navy">{{ $unit['staf_nama'] }}</strong>
                                        </div>
                                    </div>
                                @else
                                    <div class="desa-sotk-staff">
                                        <span class="small text-muted-gov">Pelayanan langsung oleh Kepala Seksi Pelayanan</span>
                                    </div>
                                @endif
                            </article>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Tingkat 4: Unsur Pelaksana Kewilayahan (Kepala Dusun I, II, III) --}}
            <div class="desa-sotk-group desa-reveal">
                <div class="desa-sotk-group-header flex-wrap">
                    <div>
                        <span class="desa-info-card-kicker mb-0">Unsur Pelaksana Kewilayahan</span>
                        <h3 class="h5 text-navy mb-0">Kepala Dusun (Dusun I, Dusun II, dan Dusun III)</h3>
                    </div>
                    <span class="desa-stat-status">Koordinasi Wilayah &amp; Kemasyarakatan Dusun</span>
                </div>

                <div class="row g-3">
                    @foreach ($unsurKewilayahan as $kadus)
                        <div class="col-md-6 col-lg-4">
                            <article class="desa-official-card">
                                <span class="desa-official-avatar" style="width: 50px; height: 50px;" aria-hidden="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" viewBox="0 0 16 16">
                                        <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6m2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0m4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4m-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10s-3.516.68-4.168 1.332c-.678.678-.83 1.418-.832 1.664z"/>
                                    </svg>
                                </span>
                                <div>
                                    <span class="desa-official-role">{{ $kadus['jabatan'] }}</span>
                                    <h4 class="desa-official-name">{{ $kadus['nama'] }}</h4>
                                    <p class="desa-official-meta">{{ $kadus['wilayah'] }}</p>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- ================================================================
         5. DEMOGRAFI & GEOGRAFIS (DATA WILAYAH DAN KEPENDUDUKAN)
         ================================================================ --}}
    <section id="data-wilayah" class="section-padding bg-surface hairline-top hairline-bottom" aria-labelledby="wilayah-title">
        <div class="container">
            <div class="row g-4 align-items-end mb-5">
                <div class="col-lg-7">
                    <span class="editorial-eyebrow">Demografi &amp; Geografis</span>
                    <h2 id="wilayah-title" class="editorial-title mb-0">Data Wilayah dan Kependudukan</h2>
                </div>
                <div class="col-lg-5">
                    <p class="text-muted-gov mb-0">
                        Informasi kondisi geografis, batas administratif, serta komposisi demografi masyarakat Desa Suko Mulyo, Kecamatan Sepaku.
                    </p>
                </div>
            </div>

            {{-- Layout Ringkasan Informasi Geografis & Demografi --}}
            <div class="row g-4 mb-4">
                @foreach ($ringkasanWilayah as $info)
                    <div class="col-sm-6 col-lg-3 desa-reveal">
                        <article class="desa-info-card">
                            <span class="desa-info-card-kicker">{{ $info['kategori'] }}</span>
                            <h3 class="h6 fw-bold text-navy mb-2">{{ $info['judul'] }}</h3>
                            <div class="mb-2">
                                <span class="desa-stat-status">{{ $info['nilai'] }}</span>
                            </div>
                            <p class="small text-muted-gov mb-0">{{ $info['keterangan'] }}</p>
                        </article>
                    </div>
                @endforeach
            </div>

            {{-- Tabel Batas Wilayah, Luas Wilayah & Tabel Kependudukan --}}
            <div class="row g-4">
                {{-- Tabel Geografis & Batas Wilayah --}}
                <div class="col-lg-6 desa-reveal">
                    <div class="desa-table-card h-100">
                        <table class="table mb-0">
                            <thead>
                                <tr>
                                    <th colspan="2">Data Geografis &amp; Batas Wilayah</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-muted-gov" style="width: 42%;">Batas Sebelah Utara</td>
                                    <td class="fw-medium">Menunggu data resmi</td>
                                </tr>
                                <tr>
                                    <td class="text-muted-gov">Batas Sebelah Selatan</td>
                                    <td class="fw-medium">Menunggu data resmi</td>
                                </tr>
                                <tr>
                                    <td class="text-muted-gov">Batas Sebelah Timur</td>
                                    <td class="fw-medium">Menunggu data resmi</td>
                                </tr>
                                <tr>
                                    <td class="text-muted-gov">Batas Sebelah Barat</td>
                                    <td class="fw-medium">Menunggu data resmi</td>
                                </tr>
                                <tr>
                                    <td class="text-muted-gov">Luas Wilayah Desa</td>
                                    <td class="fw-medium">Menunggu data resmi (Ha / km&sup2;)</td>
                                </tr>
                                <tr>
                                    <td class="text-muted-gov">Wilayah Kecamatan / Kabupaten</td>
                                    <td class="fw-medium">Kec. Sepaku, Kab. Penajam Paser Utara</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Tabel Demografi & Kependudukan --}}
                <div class="col-lg-6 desa-reveal">
                    <div class="desa-table-card h-100">
                        <table class="table mb-0">
                            <thead>
                                <tr>
                                    <th colspan="2">Data Demografi &amp; Kependudukan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-muted-gov" style="width: 45%;">Jumlah Penduduk Total</td>
                                    <td class="fw-medium">Menunggu data resmi</td>
                                </tr>
                                <tr>
                                    <td class="text-muted-gov">Penduduk Laki-Laki</td>
                                    <td class="fw-medium">Menunggu data resmi</td>
                                </tr>
                                <tr>
                                    <td class="text-muted-gov">Penduduk Perempuan</td>
                                    <td class="fw-medium">Menunggu data resmi</td>
                                </tr>
                                <tr>
                                    <td class="text-muted-gov">Jumlah Kepala Keluarga (KK)</td>
                                    <td class="fw-medium">Menunggu data resmi</td>
                                </tr>
                                <tr>
                                    <td class="text-muted-gov">Mata Pencaharian Dominan</td>
                                    <td class="fw-medium">Menunggu data resmi</td>
                                </tr>
                                <tr>
                                    <td class="text-muted-gov">Periode Pemutakhiran Data</td>
                                    <td class="fw-medium">Menunggu data resmi</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================================================================
         6. PETA WILAYAH DESA
         ================================================================ --}}
    <section id="peta-wilayah" class="section-padding" aria-labelledby="peta-title">
        <div class="container">
            <div class="row g-4 align-items-end mb-5">
                <div class="col-lg-7">
                    <span class="editorial-eyebrow">Lokasi &amp; Kewilayahan</span>
                    <h2 id="peta-title" class="editorial-title mb-0">Peta Wilayah &amp; Orientasi Lokasi</h2>
                </div>
                <div class="col-lg-5">
                    <p class="text-muted-gov mb-0">
                        Menampilkan lokasi umum wilayah Kecamatan Sepaku, Kabupaten Penajam Paser Utara. Titik koordinat spesifik Kantor Desa Suko Mulyo menunggu verifikasi resmi.
                    </p>
                </div>
            </div>

            <div class="row g-4 align-items-stretch">
                <div class="col-lg-8 desa-reveal">
                    <div class="desa-map-frame h-100 d-flex flex-column">
                        <iframe
                            class="desa-map-embed flex-grow-1"
                            title="Peta Umum Wilayah Kecamatan Sepaku, Kabupaten Penajam Paser Utara, Kalimantan Timur"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            src="https://www.google.com/maps?q=Kecamatan+Sepaku+Kabupaten+Penajam+Paser+Utara+Kalimantan+Timur&output=embed">
                        </iframe>
                        <div class="desa-profile-badge-bar d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <span class="small">Lokasi umum Kecamatan Sepaku (Titik koordinat Kantor Desa menunggu verifikasi)</span>
                            <a href="https://www.google.com/maps/search/?api=1&query=Kecamatan+Sepaku+Penajam+Paser+Utara+Kalimantan+Timur" target="_blank" rel="noopener noreferrer" class="small fw-semibold text-primary text-decoration-none">
                                Buka di Google Maps &rarr;
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 desa-reveal">
                    <div class="home-office h-100 d-flex flex-column justify-content-between">
                        <div>
                            <span class="desa-info-card-kicker">Keterangan Peta &amp; Lokasi</span>
                            <h3 class="h5 text-navy mb-3">Kantor Pemerintah Desa Suko Mulyo</h3>
                            <dl class="mb-4">
                                <dt>Wilayah Administratif</dt>
                                <dd>Desa Suko Mulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, Provinsi Kalimantan Timur</dd>
                                <dt>Status Titik Koordinat</dt>
                                <dd>Menunggu verifikasi titik koordinat resmi Kantor Pemerintah Desa Suko Mulyo</dd>
                                <dt>Alamat Lengkap Kantor</dt>
                                <dd class="mb-0">Menunggu data alamat resmi</dd>
                            </dl>
                        </div>

                        <div class="pt-3 hairline-top">
                            <a href="{{ route('home') }}#layanan-publik" class="btn btn-gov-primary w-100">
                                Akses Layanan Daring Desa
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
