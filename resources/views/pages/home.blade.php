@extends('layouts.app')

@section('title', 'Beranda')
@section('meta_description', 'Website Resmi Pemerintah Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, Kalimantan Timur. Informasi publik, layanan E-Surat, E-Lapor, dan potensi desa.')

@php
    $link = fn (string $name, ?string $fallback = null) => \Illuminate\Support\Facades\Route::has($name) ? route($name) : $fallback;

    /* Deteksi otomatis gambar lokal jika tersedia di public/images/ */
    $findFirstImage = function (string $folder): ?string {
        $files = glob(public_path("images/{$folder}/*.{jpg,jpeg,png,webp}"), GLOB_BRACE) ?: [];
        return count($files) ? asset("images/{$folder}/" . basename($files[0])) : null;
    };

    $heroImage = $findFirstImage('hero');
    $profilImage = $findFirstImage('profil');
    $wisataImage = $findFirstImage('wisata');
    $umkmImage = $findFirstImage('umkm');
    $karyaImage = $findFirstImage('karya-warga');

    /* Data dinamis (siap disuplai dari Controller/CMS pada tahap backend) */
    $beritaUtama = $beritaUtama ?? null;
    $beritaLainnya = $beritaLainnya ?? [];
    $pengumuman = $pengumuman ?? [];

    $statistikDesa = $statistikDesa ?? [
        [
            'label' => 'Jumlah Penduduk',
            'nilai' => null,
            'satuan' => 'Jiwa',
            'keterangan' => 'Data kependudukan akan ditampilkan setelah sinkronisasi SIAK desa.',
            'icon' => 'users',
        ],
        [
            'label' => 'Kepala Keluarga (KK)',
            'nilai' => null,
            'satuan' => 'KK',
            'keterangan' => 'Rekapitulasi jumlah Kepala Keluarga di wilayah Desa Sukomulyo.',
            'icon' => 'family',
        ],
        [
            'label' => 'Rukun Tetangga (RT)',
            'nilai' => null,
            'satuan' => 'RT',
            'keterangan' => 'Jumlah satuan wilayah Rukun Tetangga aktif di Desa Sukomulyo.',
            'icon' => 'map',
        ],
        [
            'label' => 'Rukun Warga / Dusun',
            'nilai' => null,
            'satuan' => 'Wilayah',
            'keterangan' => 'Jumlah pembagian wilayah administratif RW / Dusun.',
            'icon' => 'building',
        ],
    ];

    $jenisSurat = [
        'Surat Keterangan Usaha (SKU)',
        'Surat Keterangan Tidak Mampu (SKTM)',
        'Surat Keterangan Domisili',
        'Surat Pengantar SKCK',
        'Surat Pengantar Umum',
    ];
@endphp

@section('content')

    {{-- ================================================================
         1. HERO BANNER PEMERINTAHAN DESA SUKOMULYO
         ================================================================ --}}
    <section class="desa-hero-banner {{ $heroImage ? 'has-bg-photo' : '' }}" @if ($heroImage) style="background-image: url('{{ $heroImage }}');" @endif aria-labelledby="hero-title">
        {{-- Satu aksen watermark budaya Kalimantan Timur yang halus di sudut kanan --}}
        <svg class="desa-hero-accent" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200" fill="none" aria-hidden="true">
            <path d="M100 10 L190 100 L100 190 L10 100 Z" stroke="#FFFFFF" stroke-width="2"/>
            <path d="M100 40 L160 100 L100 160 L40 100 Z" stroke="#C6A45A" stroke-width="2"/>
            <path d="M100 70 L130 100 L100 130 L70 100 Z" stroke="#FFFFFF" stroke-width="1.5"/>
        </svg>

        <div class="container">
            <div class="row g-4 g-lg-5 align-items-center">
                <div class="col-lg-7">
                    <div class="desa-hero-badge">
                        <span>Pemerintah Kabupaten Penajam Paser Utara</span>
                    </div>

                    <h1 id="hero-title" class="desa-hero-heading">
                        Portal Resmi Pemerintah Desa Sukomulyo
                    </h1>

                    <p class="desa-hero-desc">
                        Selamat datang di pusat layanan informasi publik dan administrasi masyarakat Desa Sukomulyo, Kecamatan Sepaku, Provinsi Kalimantan Timur. Akses informasi pemerintahan, pengajuan surat keterangan, dan kanal aspirasi warga secara mudah dan transparan.
                    </p>

                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ $link('profil.index', '#profil-desa') }}" class="btn btn-hero-gold">
                            Profil Desa
                        </a>
                        <a href="#layanan-publik" class="btn btn-hero-light">
                            Layanan Publik
                        </a>
                    </div>
                </div>

                {{-- Panel Kanan: Akses Cepat Layanan & Informasi --}}
                <div class="col-lg-5">
                    <div class="desa-hero-showcase">
                        <div class="pb-3 mb-2 border-bottom border-light border-opacity-10">
                            <span class="small text-white opacity-75 d-block">Akses Cepat Masyarakat</span>
                            <h2 class="h5 text-white mb-0 mt-1">Menu Layanan &amp; Informasi Utama</h2>
                        </div>

                        <div class="desa-hero-quick-grid">
                            <a href="{{ $link('esurat.index', '#layanan-esurat') }}" class="desa-hero-quick-card">
                                <span class="desa-hero-quick-icon" aria-hidden="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                                        <path d="M4 0h5.293A1 1 0 0 1 10 .293L13.707 4a1 1 0 0 1 .293.707V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2m5.5 1.5v2a1 1 0 0 0 1 1h2z"/>
                                    </svg>
                                </span>
                                <div>
                                    <span class="d-block fw-semibold small">E-Surat</span>
                                    <span class="d-block text-white opacity-75" style="font-size: 0.72rem;">Permohonan Surat</span>
                                </div>
                            </a>

                            <a href="{{ $link('elapor.index', '#layanan-elapor') }}" class="desa-hero-quick-card">
                                <span class="desa-hero-quick-icon" aria-hidden="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                                        <path d="M2 1a1 1 0 0 0-1 1v8a1 1 0 0 0 1 1h9.586a2 2 0 0 1 1.414.586l2 2V2a1 1 0 0 0-1-1zm12-1a2 2 0 0 1 2 2v12.793a.5.5 0 0 1-.854.353l-2.853-2.853a1 1 0 0 0-.707-.293H2a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2z"/>
                                    </svg>
                                </span>
                                <div>
                                    <span class="d-block fw-semibold small">E-Lapor</span>
                                    <span class="d-block text-white opacity-75" style="font-size: 0.72rem;">Pengaduan Warga</span>
                                </div>
                            </a>

                            <a href="#statistik-desa" class="desa-hero-quick-card">
                                <span class="desa-hero-quick-icon" aria-hidden="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                                        <path d="M4 11H2v3h2zm5-4H7v7h2zm5-5v12h-2V2zm-2-1a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h2a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1z"/>
                                    </svg>
                                </span>
                                <div>
                                    <span class="d-block fw-semibold small">Data Desa</span>
                                    <span class="d-block text-white opacity-75" style="font-size: 0.72rem;">Statistik Wilayah</span>
                                </div>
                            </a>

                            <a href="#potensi-desa" class="desa-hero-quick-card">
                                <span class="desa-hero-quick-icon" aria-hidden="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                                        <path d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10m0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6"/>
                                    </svg>
                                </span>
                                <div>
                                    <span class="d-block fw-semibold small">Potensi Desa</span>
                                    <span class="d-block text-white opacity-75" style="font-size: 0.72rem;">Wisata &amp; UMKM</span>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================================================================
         2. PROFIL DESA (Layout 2 Kolom)
         ================================================================ --}}
    <section id="profil-desa" class="section-padding" aria-labelledby="profil-title">
        <div class="container">
            <div class="row g-4 g-lg-5 align-items-center">
                {{-- Kolom Kiri: Visual Representatif Desa Sukomulyo --}}
                <div class="col-lg-5 desa-reveal">
                    <div class="desa-profile-visual">
                        @if ($profilImage)
                            <img src="{{ $profilImage }}" alt="Pemerintah Desa Sukomulyo" class="img-fluid w-100" style="aspect-ratio: 4/3; object-fit: cover;">
                        @else
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 600 400" class="w-100 d-block" role="img" aria-label="Ilustrasi Balai Pemerintah Desa Sukomulyo">
                                <rect width="600" height="400" fill="#EAF4FC"/>
                                <path d="M0 310 Q160 275 320 305 T600 290 L600 400 L0 400 Z" fill="#D5E6F5"/>
                                {{-- Gedung Kantor Desa --}}
                                <polygon points="300,115 160,195 440,195" fill="#193B65"/>
                                <rect x="185" y="195" width="230" height="125" fill="#FFFFFF" stroke="#CBD5E1" stroke-width="2"/>
                                <rect x="175" y="320" width="250" height="10" fill="#193B65"/>
                                <rect x="210" y="215" width="12" height="105" fill="#DCE9F5"/>
                                <rect x="255" y="215" width="12" height="105" fill="#DCE9F5"/>
                                <rect x="333" y="215" width="12" height="105" fill="#DCE9F5"/>
                                <rect x="378" y="215" width="12" height="105" fill="#DCE9F5"/>
                                <rect x="282" y="245" width="36" height="75" fill="#193B65"/>
                                {{-- Tiang Bendera --}}
                                <line x1="130" y1="130" x2="130" y2="330" stroke="#193B65" stroke-width="3"/>
                                <rect x="131" y="130" width="32" height="10" fill="#D93829"/>
                                <rect x="131" y="140" width="32" height="10" fill="#FFFFFF" stroke="#CBD5E1" stroke-width="1"/>
                            </svg>
                        @endif

                        <div class="desa-profile-badge-bar d-flex justify-content-between align-items-center">
                            <span class="small fw-semibold text-navy">Pemerintah Desa Sukomulyo</span>
                            <span class="small">Kec. Sepaku, Kab. Penajam Paser Utara</span>
                        </div>
                    </div>
                </div>

                {{-- Kolom Kanan: Deskripsi & Cakupan Profil --}}
                <div class="col-lg-7 desa-reveal">
                    <span class="editorial-eyebrow">Profil Wilayah</span>
                    <h2 id="profil-title" class="editorial-title mb-3">
                        Mengenal Pemerintahan dan Wilayah Desa Sukomulyo
                    </h2>
                    <p class="editorial-lead mb-4">
                        Desa Sukomulyo merupakan bagian dari wilayah administratif Kecamatan Sepaku, Kabupaten Penajam Paser Utara, Provinsi Kalimantan Timur. Melalui portal ini, Pemerintah Desa menyajikan informasi penyelenggaraan pemerintahan dan pelayanan warga secara terbuka.
                    </p>

                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <div class="desa-profile-point">
                                <span class="desa-profile-point-icon" aria-hidden="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                        <path d="M8.5 5.5a.5.5 0 0 0-1 0v3.362l-1.429 2.38a.5.5 0 1 0 .858.515l1.5-2.5A.5.5 0 0 0 8.5 9z"/><path d="M6.5 0a.5.5 0 0 0 0 1H7v1.07a7.001 7.001 0 0 0-3.273 12.474l-.602.602a.5.5 0 0 0 .707.708l.746-.746A6.97 6.97 0 0 0 8 16a6.97 6.97 0 0 0 3.422-.892l.746.746a.5.5 0 0 0 .707-.708l-.601-.602A7.001 7.001 0 0 0 9 2.07V1h.5a.5.5 0 0 0 0-1z"/>
                                    </svg>
                                </span>
                                <div>
                                    <h3 class="h6 fw-bold mb-1">Sejarah Desa</h3>
                                    <p class="small text-muted-gov mb-0">Catatan perkembangan Desa Sukomulyo di Kecamatan Sepaku.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="desa-profile-point">
                                <span class="desa-profile-point-icon" aria-hidden="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                        <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/><path d="M10.97 4.97a.235.235 0 0 0-.02.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-1.071-1.05"/>
                                    </svg>
                                </span>
                                <div>
                                    <h3 class="h6 fw-bold mb-1">Visi &amp; Misi</h3>
                                    <p class="small text-muted-gov mb-0">Arah pembangunan dan penyelenggaraan pelayanan masyarakat.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="desa-profile-point">
                                <span class="desa-profile-point-icon" aria-hidden="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                        <path d="M7 14s-1 0-1-1 1-4 5-4 5 3 5 4-1 1-1 1zm4-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6m-5.784 6A2.24 2.24 0 0 1 5 13c0-1.355.68-2.75 1.936-3.72A6.3 6.3 0 0 0 5 9c-4 0-5 3-5 4s1 1 1 1zM4.5 8a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5"/>
                                    </svg>
                                </span>
                                <div>
                                    <h3 class="h6 fw-bold mb-1">Struktur Pemerintahan</h3>
                                    <p class="small text-muted-gov mb-0">Susunan Kepala Desa, perangkat desa, dan lembaga desa.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="desa-profile-point">
                                <span class="desa-profile-point-icon" aria-hidden="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                        <path fill-rule="evenodd" d="M15.817.113A.5.5 0 0 1 16 .5v14a.5.5 0 0 1-.402.49l-5 1a.5.5 0 0 1-.196 0L5.5 15.01l-4.902.98A.5.5 0 0 1 0 15.5v-14a.5.5 0 0 1 .402-.49l5-1a.5.5 0 0 1 .196 0L10.5.99l4.902-.98a.5.5 0 0 1 .415.103"/>
                                    </svg>
                                </span>
                                <div>
                                    <h3 class="h6 fw-bold mb-1">Wilayah Administratif</h3>
                                    <p class="small text-muted-gov mb-0">Kondisi geografis serta pembagian wilayah RT dan Dusun.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <a href="{{ $link('profil.index', '#profil-desa') }}" class="btn btn-gov-primary">
                            Baca Profil Desa Lengkap
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================================================================
         3. STATISTIK DESA (Background Biru Sangat Muda, Kartu Bersih)
         ================================================================ --}}
    <section id="statistik-desa" class="section-padding bg-surface hairline-top hairline-bottom" aria-labelledby="statistik-title">
        <div class="container">
            <div class="row g-4 align-items-end mb-5">
                <div class="col-lg-7">
                    <span class="editorial-eyebrow">Data Administrasi Desa</span>
                    <h2 id="statistik-title" class="editorial-title mb-0">Statistik Kependudukan &amp; Wilayah</h2>
                </div>
                <div class="col-lg-5">
                    <p class="text-muted-gov mb-0">
                        Indikator utama kependudukan dan satuan wilayah administrasi Pemerintah Desa Sukomulyo.
                    </p>
                </div>
            </div>

            <div class="row g-4">
                @foreach ($statistikDesa as $stat)
                    <div class="col-sm-6 col-lg-3 desa-reveal">
                        <article class="desa-stat-card">
                            <div class="d-flex justify-content-between align-items-start">
                                <span class="desa-stat-icon" aria-hidden="true">
                                    @if ($stat['icon'] === 'users')
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                                            <path d="M15 14s1 0 1-1-1-4-5-4-5 3-5 4 1 1 1 1zm-7.978-1L7 12.996c.001-.264.167-1.03.76-1.72C8.312 10.629 9.282 10 11 10c1.717 0 2.687.63 3.24 1.276.593.69.758 1.457.76 1.72l-.008.002-.014.002zM11 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4m3-2a3 3 0 1 1-6 0 3 3 0 0 1 6 0M6.936 9.28a6 6 0 0 0-1.23-.247A7 7 0 0 0 5 9c-4 0-5 3-5 4q0 1 1 1h4.216A2.24 2.24 0 0 1 5 13c0-1.01.377-2.042 1.09-2.904.243-.294.526-.569.846-.816M4.92 10A5.5 5.5 0 0 0 4 13H1c0-.26.164-1.03.76-1.724.545-.636 1.492-1.256 3.16-1.275ZM1.5 5.5a3 3 0 1 1 6 0 3 3 0 0 1-6 0m3-2a2 2 0 1 0 0 4 2 2 0 0 0 0-4"/>
                                        </svg>
                                    @elseif ($stat['icon'] === 'family')
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                                            <path d="M8.707 1.5a1 1 0 0 0-1.414 0L.646 8.146a.5.5 0 0 0 .708.708L2 8.207V13.5A1.5 1.5 0 0 0 3.5 15h9a1.5 1.5 0 0 0 1.5-1.5V8.207l.646.647a.5.5 0 0 0 .708-.708L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293zM13 7.207V13.5a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5V7.207l5-5z"/>
                                        </svg>
                                    @elseif ($stat['icon'] === 'map')
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                                            <path d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10m0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6"/>
                                        </svg>
                                    @else
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                                            <path d="M14.763.075A.5.5 0 0 1 15 .5v15a.5.5 0 0 1-.5.5h-3a.5.5 0 0 1-.5-.5V14h-1v1.5a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5V10a.5.5 0 0 1 .342-.474L6 7.64V4.5a.5.5 0 0 1 .276-.447l8-4a.5.5 0 0 1 .487.022"/>
                                        </svg>
                                    @endif
                                </span>
                                <span class="desa-stat-status">
                                    {{ $stat['nilai'] !== null ? 'Terverifikasi' : 'Menunggu Data' }}
                                </span>
                            </div>

                            <div class="desa-stat-value">
                                {{ $stat['nilai'] !== null ? $stat['nilai'] : '—' }}
                                <span class="fs-6 fw-normal text-muted-gov">{{ $stat['satuan'] }}</span>
                            </div>

                            <h3 class="desa-stat-label">{{ $stat['label'] }}</h3>
                            <p class="small text-muted-gov mb-0">{{ $stat['keterangan'] }}</p>
                        </article>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================================================================
         4. LAYANAN PUBLIK (Background Putih)
         ================================================================ --}}
    <section id="layanan-publik" class="section-padding" aria-labelledby="pelayanan-title">
        <div class="container">
            <div class="row g-4 align-items-end mb-5">
                <div class="col-lg-7">
                    <span class="editorial-eyebrow">Pelayanan Masyarakat</span>
                    <h2 id="pelayanan-title" class="editorial-title mb-0">Layanan Administrasi &amp; Pengaduan</h2>
                </div>
                <div class="col-lg-5">
                    <p class="text-muted-gov mb-0">
                        Pengajuan surat keterangan administrasi desa serta penyampaian aspirasi warga secara daring.
                    </p>
                </div>
            </div>

            {{-- 2 Kartu Layanan Utama --}}
            <div class="row g-4 mb-4">
                {{-- Kartu E-Surat --}}
                <div id="layanan-esurat" class="col-lg-6 desa-reveal">
                    <article class="desa-service-card">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <span class="desa-service-icon-box" aria-hidden="true">
                                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M5 4a.5.5 0 0 0 0 1h6a.5.5 0 0 0 0-1zm-.5 2.5A.5.5 0 0 1 5 6h6a.5.5 0 0 1 0 1H5a.5.5 0 0 1-.5-.5M5 8a.5.5 0 0 0 0 1h6a.5.5 0 0 0 0-1zm0 2a.5.5 0 0 0 0 1h3a.5.5 0 0 0 0-1z"/>
                                    <path d="M2 2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2zm10-1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1"/>
                                </svg>
                            </span>
                            <div>
                                <span class="small fw-semibold text-primary">Administrasi Kependudukan</span>
                                <h3 class="h4 mb-0">E-Surat Desa Sukomulyo</h3>
                            </div>
                        </div>

                        <p class="text-muted-gov mb-3">
                            Permohonan surat keterangan pengantar dari Pemerintah Desa secara daring dengan dukungan unggah dokumen KTP dan Kartu Keluarga (KK).
                        </p>

                        <ul class="home-service-list mb-4">
                            @foreach ($jenisSurat as $surat)
                                <li>{{ $surat }}</li>
                            @endforeach
                        </ul>

                        <div class="mt-auto pt-2 d-flex flex-wrap align-items-center justify-content-between gap-2">
                            <a href="{{ $link('esurat.index', '#layanan-esurat') }}" class="btn btn-gov-primary">
                                Buka Layanan E-Surat
                            </a>
                            <span class="small text-muted-gov">Siapkan berkas KTP &amp; KK</span>
                        </div>
                    </article>
                </div>

                {{-- Kartu E-Lapor --}}
                <div id="layanan-elapor" class="col-lg-6 desa-reveal">
                    <article class="desa-service-card">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <span class="desa-service-icon-box" aria-hidden="true">
                                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M14 1a1 1 0 0 1 1 1v8a1 1 0 0 1-1 1H4.414A2 2 0 0 0 3 11.586l-2 2V2a1 1 0 0 1 1-1zM2 0a2 2 0 0 0-2 2v12.793a.5.5 0 0 0 .854.353l2.853-2.853A1 1 0 0 1 4.414 12H14a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2z"/>
                                </svg>
                            </span>
                            <div>
                                <span class="small fw-semibold text-primary">Aspirasi &amp; Pengaduan</span>
                                <h3 class="h4 mb-0">E-Lapor Masyarakat</h3>
                            </div>
                        </div>

                        <p class="text-muted-gov mb-3">
                            Sarana penyampaian laporan lingkungan, keluhan pelayanan, maupun saran pembangunan kepada Pemerintah Desa Sukomulyo.
                        </p>

                        <ol class="home-service-steps mb-4">
                            <li>
                                <strong>Isi Formulir Laporan</strong>
                                <span>Pilih kategori laporan, lokasi kejadian, dan uraian singkat.</span>
                            </li>
                            <li>
                                <strong>Terima Nomor Tiket</strong>
                                <span>Simpan kode tiket sebagai bukti pelaporan resmi.</span>
                            </li>
                            <li>
                                <strong>Pantau Tindak Lanjut</strong>
                                <span>Lacak perkembangan penanganan laporan oleh perangkat desa.</span>
                            </li>
                        </ol>

                        <div class="mt-auto pt-2 d-flex flex-wrap align-items-center justify-content-between gap-2">
                            <a href="{{ $link('elapor.index', '#layanan-elapor') }}" class="btn btn-gov-outline">
                                Buat Laporan Baru
                            </a>
                            <x-editorial-link :href="$link('elapor.tracking')" label="Lacak Nomor Tiket" pending="Segera tersedia" />
                        </div>
                    </article>
                </div>
            </div>

            {{-- Baris Akses Layanan Lainnya --}}
            <div class="row g-3">
                <div class="col-md-4 desa-reveal">
                    <div class="desa-service-mini-card">
                        <span class="desa-profile-point-icon" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0"/>
                            </svg>
                        </span>
                        <div>
                            <h4 class="h6 fw-bold mb-1">Cek Status Pengajuan</h4>
                            <p class="small text-muted-gov mb-0">Pantau proses verifikasi permohonan surat dan tiket laporan warga.</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 desa-reveal">
                    <div class="desa-service-mini-card">
                        <span class="desa-profile-point-icon" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16m.93-9.412-1 4.705c-.07.34.029.533.304.533.194 0 .487-.07.686-.246l-.088.416c-.287.346-.92.598-1.465.598-.703 0-1.002-.422-.808-1.319l.738-3.468c.064-.293.006-.399-.287-.47l-.451-.081.082-.381 2.29-.287zM8 5.5a1 1 0 1 1 0-2 1 1 0 0 1 0 2"/>
                            </svg>
                        </span>
                        <div>
                            <h4 class="h6 fw-bold mb-1">Panduan Persyaratan</h4>
                            <p class="small text-muted-gov mb-0">Informasi kelengkapan dokumen pengantar administrasi kependudukan.</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 desa-reveal">
                    <div class="desa-service-mini-card">
                        <span class="desa-profile-point-icon" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71z"/><path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16m7-8A7 7 0 1 1 1 8a7 7 0 0 1 14 0"/>
                            </svg>
                        </span>
                        <div>
                            <h4 class="h6 fw-bold mb-1">Layanan Tatap Muka</h4>
                            <p class="small text-muted-gov mb-0">Pelayanan langsung di Kantor Pemerintah Desa Sukomulyo pada jam kerja.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================================================================
         5. BERITA DAN PENGUMUMAN (Background Biru Sangat Muda)
         ================================================================ --}}
    <section id="berita-terbaru" class="section-padding bg-surface hairline-top hairline-bottom" aria-labelledby="berita-title">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-5">
                <div>
                    <span class="editorial-eyebrow">Publikasi Resmi</span>
                    <h2 id="berita-title" class="editorial-title mb-0">Berita Kegiatan &amp; Pengumuman</h2>
                </div>
                <x-editorial-link :href="$link('berita.index')" label="Lihat Semua Publikasi" pending="Segera tersedia" />
            </div>

            <div class="row g-4">
                {{-- Kartu Berita Utama --}}
                <div class="col-lg-7 desa-reveal">
                    <article class="desa-news-main-card">
                        <div class="desa-news-thumb">
                            @if ($beritaUtama && data_get($beritaUtama, 'gambar'))
                                <img src="{{ data_get($beritaUtama, 'gambar') }}" alt="{{ data_get($beritaUtama, 'judul') }}">
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 450" class="w-100 h-100 d-block" role="img" aria-label="Publikasi Resmi Pemerintah Desa Sukomulyo">
                                    <rect width="800" height="450" fill="#193B65"/>
                                    <rect x="64" y="96" width="56" height="3" fill="#C6A45A"/>
                                    <text x="64" y="155" fill="#FFFFFF" font-family="Georgia, serif" font-size="30" font-weight="bold">Publikasi &amp; Dokumentasi Resmi</text>
                                    <text x="64" y="198" fill="#EAF4FC" font-family="Georgia, serif" font-size="26">Pemerintah Desa Sukomulyo</text>
                                    <text x="64" y="250" fill="#BFD2E6" font-family="sans-serif" font-size="16">Kecamatan Sepaku, Kabupaten Penajam Paser Utara</text>
                                </svg>
                            @endif
                        </div>

                        <div class="p-4">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="desa-news-badge">{{ $beritaUtama ? data_get($beritaUtama, 'kategori', 'Berita Utama') : 'Informasi Resmi' }}</span>
                                <span class="small text-muted-gov">{{ $beritaUtama ? data_get($beritaUtama, 'tanggal') : 'Pemerintah Desa Sukomulyo' }}</span>
                            </div>

                            <h3 class="h4 mb-2">
                                @if ($beritaUtama)
                                    <a href="{{ data_get($beritaUtama, 'url') }}" class="text-navy text-decoration-none">{{ data_get($beritaUtama, 'judul') }}</a>
                                @else
                                    Kanal Berita Kegiatan &amp; Informasi Pemerintahan Desa
                                @endif
                            </h3>

                            <p class="text-muted-gov mb-0">
                                {{ $beritaUtama ? data_get($beritaUtama, 'ringkasan') : 'Liputan kegiatan musyawarah desa, program kemasyarakatan, serta pelaksanaan pembangunan di Desa Sukomulyo akan diperbarui secara berkala oleh Pemerintah Desa.' }}
                            </p>
                        </div>
                    </article>
                </div>

                {{-- Kolom Kanan: Daftar Kartu Berita & Pengumuman --}}
                <div class="col-lg-5 desa-reveal">
                    <div class="d-flex flex-column gap-3 h-100 justify-content-between">
                        <div class="desa-news-side-card">
                            <div class="desa-news-date-box" aria-hidden="true">
                                <span class="fw-bold text-navy small">INFO</span>
                            </div>
                            <div>
                                <span class="small fw-semibold text-primary">Pengumuman Resmi</span>
                                <h4 class="h6 fw-bold mb-1 mt-1">Pemberitahuan Layanan Administrasi Desa</h4>
                                <p class="small text-muted-gov mb-0">
                                    Jadwal kegiatan desa, undangan warga, dan edaran resmi pemerintah desa akan ditampilkan pada bagian ini.
                                </p>
                            </div>
                        </div>

                        <div class="desa-news-side-card">
                            <div class="desa-news-date-box" aria-hidden="true">
                                <span class="fw-bold text-navy small">KEG</span>
                            </div>
                            <div>
                                <span class="small fw-semibold text-primary">Kegiatan Masyarakat</span>
                                <h4 class="h6 fw-bold mb-1 mt-1">Dokumentasi Program &amp; Kemasyarakatan</h4>
                                <p class="small text-muted-gov mb-0">
                                    Agenda gotong royong, kegiatan PKK, dan pembinaan masyarakat Desa Sukomulyo.
                                </p>
                            </div>
                        </div>

                        <div class="desa-news-side-card">
                            <div class="desa-news-date-box" aria-hidden="true">
                                <span class="fw-bold text-navy small">PEM</span>
                            </div>
                            <div>
                                <span class="small fw-semibold text-primary">Pembangunan Desa</span>
                                <h4 class="h6 fw-bold mb-1 mt-1">Informasi Pelaksanaan Pembangunan</h4>
                                <p class="small text-muted-gov mb-0">
                                    Perkembangan kegiatan pembangunan infrastruktur dan lingkungan di wilayah Desa Sukomulyo.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================================================================
         6. POTENSI DESA (Background Putih, 3 Kartu Visual Bersih)
         ================================================================ --}}
    <section id="potensi-desa" class="section-padding" aria-labelledby="potensi-title">
        <div class="container">
            <div class="row g-4 align-items-end mb-5">
                <div class="col-lg-7">
                    <span class="editorial-eyebrow">Potensi Wilayah</span>
                    <h2 id="potensi-title" class="editorial-title mb-0">Potensi Wisata, UMKM, dan Karya Warga</h2>
                </div>
                <div class="col-lg-5">
                    <p class="text-muted-gov mb-0">
                        Pengenalan destinasi wisata lokal, produk usaha masyarakat, serta kreasi dan budaya warga Desa Sukomulyo.
                    </p>
                </div>
            </div>

            <div class="row g-4">
                {{-- 1. Kartu Destinasi Wisata --}}
                <div class="col-lg-4 desa-reveal">
                    <article class="desa-potential-card">
                        <div class="desa-potential-thumb">
                            @if ($wisataImage)
                                <img src="{{ $wisataImage }}" alt="Destinasi Wisata Desa Sukomulyo">
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 480 300" class="w-100 h-100 d-block" role="img" aria-label="Ilustrasi Destinasi Wisata Desa">
                                    <rect width="480" height="300" fill="#EAF4FC"/>
                                    <path d="M0 215 Q130 155 260 200 T480 180 L480 300 L0 300 Z" fill="#C9E0F2"/>
                                    <path d="M0 250 Q170 210 320 245 T480 230 L480 300 L0 300 Z" fill="#193B65"/>
                                    <text x="32" y="64" fill="#244F7D" font-family="sans-serif" font-size="12" font-weight="bold" letter-spacing="1.5">POTENSI DESA</text>
                                    <text x="32" y="96" fill="#193B65" font-family="Georgia, serif" font-size="22" font-weight="bold">Destinasi Wisata</text>
                                </svg>
                            @endif
                        </div>
                        <div class="desa-potential-body">
                            <span class="desa-info-card-kicker">Wisata &amp; Lingkungan</span>
                            <h3 class="h5 text-navy mb-2">Destinasi Wisata Desa</h3>
                            <p class="small text-muted-gov mb-4">
                                Informasi daya tarik wisata alam dan lingkungan di Desa Sukomulyo beserta petunjuk lokasi dan fasilitas.
                            </p>
                            <div class="mt-auto">
                                <x-editorial-link :href="$link('wisata.index')" label="Jelajahi Wisata Desa" pending="Segera hadir" />
                            </div>
                        </div>
                    </article>
                </div>

                {{-- 2. Kartu Katalog UMKM --}}
                <div class="col-lg-4 desa-reveal">
                    <article class="desa-potential-card">
                        <div class="desa-potential-thumb">
                            @if ($umkmImage)
                                <img src="{{ $umkmImage }}" alt="Katalog UMKM Desa Sukomulyo">
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 480 300" class="w-100 h-100 d-block" role="img" aria-label="Ilustrasi Katalog UMKM Desa">
                                    <rect width="480" height="300" fill="#EAF4FC"/>
                                    <rect x="0" y="235" width="480" height="65" fill="#193B65"/>
                                    <rect x="32" y="135" width="120" height="100" rx="6" fill="#FFFFFF" stroke="#CBD5E1" stroke-width="2"/>
                                    <rect x="172" y="155" width="120" height="80" rx="6" fill="#FFFFFF" stroke="#CBD5E1" stroke-width="2"/>
                                    <text x="32" y="64" fill="#244F7D" font-family="sans-serif" font-size="12" font-weight="bold" letter-spacing="1.5">EKONOMI WARGA</text>
                                    <text x="32" y="96" fill="#193B65" font-family="Georgia, serif" font-size="22" font-weight="bold">Produk UMKM Desa</text>
                                </svg>
                            @endif
                        </div>
                        <div class="desa-potential-body">
                            <span class="desa-info-card-kicker">Usaha Masyarakat</span>
                            <h3 class="h5 text-navy mb-2">Katalog UMKM Digital</h3>
                            <p class="small text-muted-gov mb-4">
                                Direktori produk olahan pangan, pertanian, dan usaha mikro warga Desa Sukomulyo dengan kontak pemesanan.
                            </p>
                            <div class="mt-auto">
                                <x-editorial-link :href="$link('umkm.index')" label="Lihat Katalog UMKM" pending="Segera hadir" />
                            </div>
                        </div>
                    </article>
                </div>

                {{-- 3. Kartu Karya & Inovasi Warga --}}
                <div class="col-lg-4 desa-reveal">
                    <article class="desa-potential-card">
                        <div class="desa-potential-thumb">
                            @if ($karyaImage)
                                <img src="{{ $karyaImage }}" alt="Karya dan Inovasi Warga Desa Sukomulyo">
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 480 300" class="w-100 h-100 d-block" role="img" aria-label="Ilustrasi Karya dan Inovasi Warga">
                                    <rect width="480" height="300" fill="#EAF4FC"/>
                                    <rect x="0" y="235" width="480" height="65" fill="#193B65"/>
                                    <circle cx="370" cy="145" r="55" fill="#D5E6F5"/>
                                    <text x="32" y="64" fill="#244F7D" font-family="sans-serif" font-size="12" font-weight="bold" letter-spacing="1.5">KREATIVITAS LOKAL</text>
                                    <text x="32" y="96" fill="#193B65" font-family="Georgia, serif" font-size="22" font-weight="bold">Karya &amp; Budaya Warga</text>
                                </svg>
                            @endif
                        </div>
                        <div class="desa-potential-body">
                            <span class="desa-info-card-kicker">Kreativitas &amp; Budaya</span>
                            <h3 class="h5 text-navy mb-2">Karya &amp; Inovasi Warga</h3>
                            <p class="small text-muted-gov mb-4">
                                Dokumentasi kerajinan tangan, kegiatan seni budaya, serta gagasan inovatif masyarakat Desa Sukomulyo.
                            </p>
                            <div class="mt-auto">
                                <x-editorial-link :href="$link('karya.index')" label="Lihat Karya Warga" pending="Segera hadir" />
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </div>
    </section>

    {{-- ================================================================
         7. PENUTUP & INFORMASI PELAYANAN KANTOR DESA
         ================================================================ --}}
    <section id="kontak-pelayanan" class="section-padding bg-surface hairline-top" aria-labelledby="penutup-title">
        <div class="container">
            <div class="row g-4 g-lg-5 align-items-center">
                <div class="col-lg-7">
                    <span class="editorial-eyebrow">Pelayanan Resmi</span>
                    <h2 id="penutup-title" class="home-closing-title mb-3">
                        Butuh Surat Pengantar atau Ingin Menyampaikan Aspirasi?
                    </h2>
                    <p class="editorial-lead mb-4">
                        Gunakan fasilitas pelayanan daring Pemerintah Desa Sukomulyo atau kunjungi langsung Kantor Desa pada jam pelayanan kerja.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ $link('esurat.index', '#layanan-esurat') }}" class="btn btn-gov-primary">
                            Ajukan Surat Sekarang
                        </a>
                        <a href="{{ $link('elapor.index', '#layanan-elapor') }}" class="btn btn-gov-outline">
                            Kirim Laporan / Aspirasi
                        </a>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="home-office">
                        <h3 class="h5 mb-3 text-navy">Kantor Pemerintah Desa Sukomulyo</h3>
                        <dl class="mb-0">
                            <dt>Wilayah Administrasi</dt>
                            <dd>Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, Provinsi Kalimantan Timur</dd>
                            <dt>Alamat Lengkap Kantor</dt>
                            <dd>Menunggu data alamat resmi</dd>
                            <dt>Jam Pelayanan</dt>
                            <dd class="mb-0">Menunggu jadwal pelayanan resmi</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
