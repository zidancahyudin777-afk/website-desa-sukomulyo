@php
    $routes = [
        'home' => \Illuminate\Support\Facades\Route::has('home') ? route('home') : url('/'),
        'profil' => \Illuminate\Support\Facades\Route::has('profil.index') ? route('profil.index') : url('/#profil-desa'),
        'esurat' => \Illuminate\Support\Facades\Route::has('esurat.index') ? route('esurat.index') : url('/#layanan-esurat'),
        'elapor' => \Illuminate\Support\Facades\Route::has('elapor.index') ? route('elapor.index') : url('/#layanan-elapor'),
        'wisata' => \Illuminate\Support\Facades\Route::has('wisata.index') ? route('wisata.index') : url('/#potensi-desa'),
        'umkm' => \Illuminate\Support\Facades\Route::has('umkm.index') ? route('umkm.index') : url('/#potensi-desa'),
        'karya' => \Illuminate\Support\Facades\Route::has('karya.index') ? route('karya.index') : url('/#potensi-desa'),
        'berita' => \Illuminate\Support\Facades\Route::has('berita.index') ? route('berita.index') : url('/#berita-terbaru'),
    ];

    $logoPath = 'images/logo/logo-desa.png';
    $hasLogo = file_exists(public_path($logoPath));
@endphp

<header class="sticky-top">
    <nav class="navbar navbar-expand-lg site-navbar js-site-navbar" aria-label="Navigasi Utama">
        <div class="container">
            {{-- Identitas & Logo Desa --}}
            <a class="navbar-brand d-flex align-items-center gap-3 py-0" href="{{ $routes['home'] }}">
                @if ($hasLogo)
                    <img src="{{ asset($logoPath) }}" alt="Logo Pemerintah Desa Sukomulyo" class="navbar-logo">
                @else
                    <span class="navbar-logo-monogram" aria-hidden="true">SM</span>
                @endif
                <span class="d-flex flex-column lh-sm">
                    <span class="brand-title">Desa Sukomulyo</span>
                    <span class="brand-subtitle">Kec. Sepaku &bull; Penajam Paser Utara</span>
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
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('profil.*') ? 'active' : '' }}" href="{{ $routes['profil'] }}">Profil Desa</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('esurat.*') ? 'active' : '' }}" href="{{ $routes['esurat'] }}">Layanan Surat</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('elapor.*') ? 'active' : '' }}" href="{{ $routes['elapor'] }}">Pengaduan</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('wisata.*', 'umkm.*', 'karya.*') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Potensi Desa
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end site-dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="{{ $routes['wisata'] }}">Destinasi Wisata</a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ $routes['umkm'] }}">Katalog UMKM</a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ $routes['karya'] }}">Karya &amp; Inovasi Warga</a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('berita.*') ? 'active' : '' }}" href="{{ $routes['berita'] }}">Berita</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>
