@php
    $routes = [
        'home' => route('home'),
        'profil' => route('profil.index'),
        'statistik' => route('statistik'),
        'struktur' => route('struktur-organisasi'),
        'esurat' => route('esurat.index'),
        'status_permohonan' => route('layanan.status-permohonan'),
        'elapor' => route('elapor.index'),
        'wisata' => route('wisata.index'),
        'umkm' => route('umkm.index'),
        'karya' => route('karya.index'),
        'berita' => route('berita.index'),
        'galeri' => route('galeri.index'),
        'kontak' => route('home') . '#kontak-pelayanan',
    ];

    $logoAsset = file_exists(public_path('images/logo/logo-desa.png'))
        ? asset('images/logo/logo-desa.png')
        : (file_exists(public_path('images/logo/logo-ppu.png'))
            ? asset('images/logo/logo-ppu.png')
            : asset('images/logo/logo-ppu.svg'));
@endphp

<header class="sticky-top site-header-sticky">
    <nav class="navbar site-navbar gov-navbar js-site-navbar" aria-label="Navigasi Utama">
        <div class="container gov-navbar-inner">
            {{-- Identitas & Lambang Kabupaten Penajam Paser Utara --}}
            <a class="navbar-brand d-flex align-items-center gap-2 gap-sm-3 py-0 me-0 gov-brand-link" href="{{ $routes['home'] }}">
                <img src="{{ $logoAsset }}" alt="Lambang Kabupaten Penajam Paser Utara" width="40" height="46" class="navbar-logo">
                <span class="d-flex flex-column gov-brand-text">
                    <span class="gov-brand-title">Pemerintah Desa Sukomulyo</span>
                    <span class="gov-brand-sub">Kec. Sepaku, Kab. Penajam Paser Utara</span>
                </span>
            </a>

            {{-- Tombol Menu Mobile --}}
            <button class="navbar-toggler site-navbar-toggler js-nav-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbarCollapse" aria-controls="mainNavbarCollapse" aria-expanded="false" aria-label="Buka menu navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>

            {{-- Menu Navigasi --}}
            <div class="collapse navbar-collapse js-navbar-collapse gov-navbar-collapse" id="mainNavbarCollapse">
                {{-- Grup Layanan Menonjol khusus Panel Mobile --}}
                <div class="gov-mobile-service-group" aria-label="Akses cepat layanan publik">
                    <span class="gov-mobile-group-label">Layanan Cepat Warga</span>
                    <div class="gov-mobile-service-actions">
                        <a class="btn btn-gov-primary w-100" href="{{ $routes['esurat'] }}">Ajukan E-Surat</a>
                        <a class="btn btn-gov-outline w-100" href="{{ $routes['status_permohonan'] }}">Cek Status Permohonan</a>
                        <a class="btn btn-gov-outline w-100" href="{{ $routes['elapor'] }}">Pengaduan E-Lapor</a>
                    </div>
                </div>

                <ul class="navbar-nav gov-navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ $routes['home'] }}">Beranda</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle gov-dropdown-toggle {{ request()->routeIs('profil.*', 'statistik', 'struktur-organisasi') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span>Profil Desa</span>
                            <svg class="gov-nav-chevron" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 6l4 4 4-4"/></svg>
                        </a>
                        <ul class="dropdown-menu site-dropdown-menu">
                            <li><a class="dropdown-item" href="{{ $routes['profil'] }}">Profil &amp; Pemerintahan</a></li>
                            <li><a class="dropdown-item" href="{{ $routes['struktur'] }}">Struktur Organisasi</a></li>
                            <li><a class="dropdown-item" href="{{ $routes['statistik'] }}">Statistik Kependudukan</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle gov-dropdown-toggle {{ request()->routeIs('esurat.*', 'layanan.status-permohonan', 'elapor.*') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span>Layanan Publik</span>
                            <svg class="gov-nav-chevron" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 6l4 4 4-4"/></svg>
                        </a>
                        <ul class="dropdown-menu site-dropdown-menu">
                            <li><a class="dropdown-item" href="{{ $routes['esurat'] }}">Pelayanan Surat (E-Surat)</a></li>
                            <li><a class="dropdown-item" href="{{ $routes['status_permohonan'] }}">Cek Status Permohonan</a></li>
                            <li><a class="dropdown-item" href="{{ $routes['elapor'] }}">Pengaduan Warga (E-Lapor)</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('berita.*') ? 'active' : '' }}" href="{{ $routes['berita'] }}">Berita</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('galeri.*') ? 'active' : '' }}" href="{{ $routes['galeri'] }}">Galeri</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle gov-dropdown-toggle {{ request()->routeIs('wisata.*', 'umkm.*', 'karya.*') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span>Potensi Desa</span>
                            <svg class="gov-nav-chevron" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 6l4 4 4-4"/></svg>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end site-dropdown-menu">
                            <li><a class="dropdown-item" href="{{ $routes['wisata'] }}">Destinasi Wisata</a></li>
                            <li><a class="dropdown-item" href="{{ $routes['umkm'] }}">Katalog UMKM</a></li>
                            <li><a class="dropdown-item" href="{{ $routes['karya'] }}">Karya &amp; Inovasi Warga</a></li>
                        </ul>
                    </li>
                    <li class="nav-item gov-navbar-cta-item">
                        <a class="nav-link gov-navbar-cta" href="{{ $routes['esurat'] }}">Ajukan Surat</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>
