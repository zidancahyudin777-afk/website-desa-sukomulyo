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

    $logoPath = 'images/logo/logo-desa.png';
    $hasLogo = file_exists(public_path($logoPath));
@endphp

<header class="sticky-top">
    <nav class="navbar navbar-expand-lg site-navbar gov-navbar js-site-navbar" aria-label="Navigasi Utama">
        <div class="container">
            {{-- Identitas & Lambang Pemerintah Desa --}}
            <a class="navbar-brand d-flex align-items-center gap-3 py-0" href="{{ $routes['home'] }}">
                @if ($hasLogo)
                    <img src="{{ asset($logoPath) }}" alt="Logo Pemerintah Desa Sukomulyo" class="navbar-logo">
                @else
                    {{-- Lambang Perisai Pemerintahan Desa Kalimantan Timur --}}
                    <span class="gov-crest" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="46" height="46" viewBox="0 0 48 48" fill="none">
                            <path d="M24 3L6 10V23C6 34.4 13.7 43.8 24 46C34.3 43.8 42 34.4 42 23V10L24 3Z" fill="#193B65" stroke="#C6A45A" stroke-width="2"/>
                            <path d="M24 7L10 12.5V22.8C10 31.8 15.9 39.4 24 41.4C32.1 39.4 38 31.8 38 22.8V12.5L24 7Z" stroke="#EAF4FC" stroke-opacity="0.35" stroke-width="1"/>
                            <path d="M24 12L31 24L24 36L17 24L24 12Z" fill="#C6A45A" fill-opacity="0.2" stroke="#C6A45A" stroke-width="1.5"/>
                            <path d="M24 16L26.2 20.6L31.2 21.3L27.6 24.8L28.5 29.8L24 27.4L19.5 29.8L20.4 24.8L16.8 21.3L21.8 20.6L24 16Z" fill="#C6A45A"/>
                        </svg>
                    </span>
                @endif
                <span class="d-flex flex-column">
                    <span class="gov-brand-kicker">Kabupaten Penajam Paser Utara</span>
                    <span class="gov-brand-title">Pemerintah Desa Sukomulyo</span>
                    <span class="gov-brand-sub">Kecamatan Sepaku &bull; Kalimantan Timur</span>
                </span>
            </a>

            {{-- Tombol Menu Mobile --}}
            <button class="navbar-toggler site-navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbarCollapse" aria-controls="mainNavbarCollapse" aria-expanded="false" aria-label="Buka menu navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>

            {{-- Menu Navigasi --}}
            <div class="collapse navbar-collapse js-navbar-collapse" id="mainNavbarCollapse">
                <ul class="navbar-nav ms-auto align-items-lg-center pt-3 pt-lg-0">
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
