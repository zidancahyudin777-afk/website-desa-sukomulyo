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
    $beritaLainnya = collect($beritaLainnya ?? []);
    $pengumuman = $pengumuman ?? [];
    $potensi = $potensi ?? [];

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

@section('header')
    <div class="site-header--hero-overlay js-hero-header">
        @includeIf('components.topbar')
        @includeIf('components.navbar')
    </div>
@endsection

@section('content')
    @php
        $heroSlides = collect($heroSlides ?? []);
        $defaultHeroJudul = 'Portal Resmi Desa Sukomulyo';
        $defaultHeroSubjudul = 'Pemerintahan, Pelayanan Publik, Potensi Desa, dan Informasi Warga';
        $firstSlide = $heroSlides->first();
        $initialHeroJudul = $firstSlide && $firstSlide->judul ? $firstSlide->judul : $defaultHeroJudul;
        $initialHeroSubjudul = $firstSlide && $firstSlide->subjudul ? $firstSlide->subjudul : $defaultHeroSubjudul;
    @endphp

    {{-- ================================================================
         1. HERO BANNER FULL-BLEED PEMERINTAHAN DESA SUKOMULYO
         ================================================================ --}}
    <section
        class="home-hero-portal js-hero-slider {{ ($heroSlides->isNotEmpty() || $heroImage) ? 'has-bg-photo' : '' }}"
        @if ($heroSlides->isEmpty() && $heroImage) style="background-image: url('{{ $heroImage }}');" @endif
        aria-labelledby="hero-title">

        @if ($heroSlides->isNotEmpty())
            <div class="home-hero-slides">
                @foreach ($heroSlides as $slide)
                    <img
                        src="{{ $slide->gambar }}"
                        alt="{{ $slide->teks_alt ?: ($slide->judul ?: 'Suasana Desa Sukomulyo') }}"
                        class="home-hero-slide {{ $loop->first ? 'is-active' : '' }}"
                        data-judul="{{ $slide->judul ?: $defaultHeroJudul }}"
                        data-subjudul="{{ $slide->subjudul ?: $defaultHeroSubjudul }}"
                        loading="{{ $loop->first ? 'eager' : 'lazy' }}">
                @endforeach
            </div>
        @elseif (! $heroImage)
            {{-- Pola geometris halus fallback ketika foto hero belum tersedia --}}
            <svg class="home-hero-portal-pattern" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 600" fill="none" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
                <circle cx="960" cy="140" r="240" stroke="#C6A45A" stroke-opacity="0.14" stroke-width="1.2"/>
                <circle cx="960" cy="140" r="170" stroke="#FFFFFF" stroke-opacity="0.08" stroke-width="1"/>
                <circle cx="220" cy="480" r="210" stroke="#FFFFFF" stroke-opacity="0.08" stroke-width="1"/>
                <path d="M0 440 Q300 370 600 430 T1200 390" stroke="#C6A45A" stroke-opacity="0.16" stroke-width="1.5"/>
                <path d="M0 490 Q320 420 640 475 T1200 445" stroke="#FFFFFF" stroke-opacity="0.08" stroke-width="1"/>
            </svg>
        @endif

        <div class="container position-relative home-hero-portal-inner">
            <div class="home-hero-portal-content">
                <h1 id="hero-title" class="home-hero-portal-title js-hero-title">
                    {{ $initialHeroJudul }}
                </h1>

                <p id="hero-subtitle" class="home-hero-portal-subtitle js-hero-subtitle">
                    {{ $initialHeroSubjudul }}
                </p>

                <div class="home-hero-portal-actions">
                    <a href="{{ $link('esurat.index', '#layanan-esurat') }}" class="btn btn-hero-gold">
                        Ajukan E-Surat
                    </a>
                    <a href="#layanan-publik" class="btn btn-hero-light">
                        Layanan Publik
                    </a>
                </div>
            </div>
        </div>

        @if ($heroSlides->count() > 1)
            <div class="home-hero-dots" role="tablist" aria-label="Pilih gambar latar hero">
                @foreach ($heroSlides as $slide)
                    <button
                        type="button"
                        class="home-hero-dot {{ $loop->first ? 'is-active' : '' }}"
                        data-slide-to="{{ $loop->index }}"
                        aria-label="Tampilkan gambar hero ke-{{ $loop->iteration }}"
                        aria-current="{{ $loop->first ? 'true' : 'false' }}">
                        <span class="home-hero-dot-visual" aria-hidden="true"></span>
                    </button>
                @endforeach
            </div>
        @endif
    </section>

    @include('pages.home._berita')

    @include('pages.home._layanan')

    @include('pages.home._statistik')

    {{-- ================================================================
         2. PROFIL DESA (Layout 2 Kolom)
         ================================================================ --}}
    <section id="profil-desa" class="home-section home-section--soft" aria-labelledby="profil-title">
        <div class="container">
            <div class="row g-4 g-lg-5 align-items-center">
                {{-- Kolom Kiri: Visual Representatif Desa Sukomulyo --}}
                <div class="col-lg-5 order-lg-2 desa-reveal">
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
                <div class="col-lg-7 order-lg-1 desa-reveal">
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


    @include('pages.home._potensi')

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
                    {{-- TODO: Ganti placeholder alamat lengkap dan jam pelayanan dengan data resmi kantor desa --}}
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