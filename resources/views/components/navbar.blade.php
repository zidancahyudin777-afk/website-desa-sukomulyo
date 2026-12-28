@php
    $routes = [
        'home' => \Illuminate\Support\Facades\Route::has('home') ? route('home') : url('/'),
        'profil' => \Illuminate\Support\Facades\Route::has('profil.index') ? route('profil.index') : url('/#profil-desa'),
        'statistik' => url('/#statistik-desa'),
        'esurat' => \Illuminate\Support\Facades\Route::has('esurat.index') ? route('esurat.index') : url('/#layanan-esurat'),
        'elapor' => \Illuminate\Support\Facades\Route::has('elapor.index') ? route('elapor.index') : url('/#layanan-elapor'),
        'wisata' => \Illuminate\Support\Facades\Route::has('wisata.index') ? route('wisata.index') : url('/#potensi-desa'),
        'umkm' => \Illuminate\Support\Facades\Route::has('umkm.index') ? route('umkm.index') : url('/#potensi-desa'),
        'karya' => \Illuminate\Support\Facades\Route::has('karya.index') ? route('karya.index') : url('/#potensi-desa'),
        'berita' => \Illuminate\Support\Facades\Route::has('berita.index') ? route('berita.index') : url('/#berita-terbaru'),
        'galeri' => \Illuminate\Support\Facades\Route::has('galeri.index') ? route('galeri.index') : url('/#berita-terbaru'),
        'kontak' => url('/#kontak-pelayanan'),
    ];

    $logoAsset = file_exists(public_path('images/logo/logo-desa.png'))
        ? asset('images/logo/logo-desa.png')
        : (file_exists(public_path('images/logo/logo-ppu.png'))
            ? asset('images/logo/logo-ppu.png')
            : asset('images/logo/logo-ppu.svg'));
@endphp

<header class="sticky-top">
    <nav class="navbar navbar-expand-lg site-navbar gov-navbar js-site-navbar" aria-label="Navigasi Utama">
        <div class="container d-flex flex-wrap align-items-center justify-content-between gap-2 gap-lg-3">
            {{-- Identitas & Lambang Kabupaten Penajam Paser Utara --}}
            <a class="navbar-brand d-flex align-items-center gap-2 gap-sm-3 py-0 me-0 gov-brand-link" href="{{ $routes['home'] }}">
                <img src="{{ $logoAsset }}" alt="Lambang Kabupaten Penajam Paser Utara" width="40" height="46" class="navbar-logo">
                <span class="d-flex flex-column gov-brand-text">
                    <span class="gov-brand-kicker">Kabupaten Penajam Paser Utara</span>
                    <span class="gov-brand-title">Pemerintah Desa Sukomulyo</span>
                    <span class="gov-brand-sub">Kecamatan Sepaku &bull; Kalimantan Timur</span>
                </span>
            </a>

            {{-- Tombol Menu Mobile --}}
            <button class="navbar-toggler site-navbar-toggler ms-auto ms-lg-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbarCollapse" aria-controls="mainNavbarCollapse" aria-expanded="false" aria-label="Buka menu navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>

            {{-- Menu Navigasi --}}
            <div class="collapse navbar-collapse js-navbar-collapse" id="mainNavbarCollapse">
                <ul class="navbar-nav ms-auto align-items-lg-center justify-content-lg-end flex-lg-wrap pt-3 pt-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ $routes['home'] }}">Beranda</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('profil.*') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Profil Desa
                        </a>
                        <ul class="dropdown-menu site-dropdown-menu">
                            <li><a class="dropdown-item" href="{{ $routes['profil'] }}">Profil &amp; Pemerintahan</a></li>
                            <li><a class="dropdown-item" href="{{ $routes['statistik'] }}">Statistik Kependudukan</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('esurat.*', 'elapor.*') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Layanan Publik
                        </a>
                        <ul class="dropdown-menu site-dropdown-menu">
                            <li><a class="dropdown-item" href="{{ $routes['esurat'] }}">Pelayanan Surat (E-Surat)</a></li>
                            <li><a class="dropdown-item" href="{{ $routes['elapor'] }}">Pengaduan Warga (E-Lapor)</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('berita.*') ? 'active' : '' }}" href="{{ $routes['berita'] }}">Berita &amp; Informasi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('galeri.*') ? 'active' : '' }}" href="{{ $routes['galeri'] }}">Galeri</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('wisata.*', 'umkm.*', 'karya.*') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Potensi Desa
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end site-dropdown-menu">
                            <li><a class="dropdown-item" href="{{ $routes['wisata'] }}">Destinasi Wisata</a></li>
                            <li><a class="dropdown-item" href="{{ $routes['umkm'] }}">Katalog UMKM</a></li>
                            <li><a class="dropdown-item" href="{{ $routes['karya'] }}">Karya &amp; Inovasi Warga</a></li>
                        </ul>
                    </li>
                    <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                        <a class="nav-link gov-navbar-cta" href="{{ $routes['esurat'] }}">Ajukan Surat</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>
