<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>Admin — @yield('title', 'Panel Admin') — Desa Sukomulyo</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-body">
    @auth
        <div class="admin-shell">
            {{-- Sidebar (permanen di desktop lg+, offcanvas di mobile) --}}
            <aside id="adminSidebar" class="admin-sidebar offcanvas-lg offcanvas-start" tabindex="-1" aria-label="Navigasi Panel Admin">
                <div class="admin-sidebar-brand justify-content-between">
                    <a href="{{ route('admin.dashboard') }}" class="admin-sidebar-brand-link d-flex align-items-center gap-2 text-decoration-none min-w-0 flex-grow-1">
                        <img src="{{ asset('images/logo/logo-ppu.png') }}" alt="Lambang Kabupaten Penajam Paser Utara" width="32" height="36" class="admin-sidebar-logo">
                        <div class="min-w-0">
                            <span class="d-block text-uppercase fw-bold text-muted-gov text-truncate" style="font-size: 0.65rem; letter-spacing: 0.06em;">Panel Admin</span>
                            <span class="d-block font-editorial fw-bold text-navy text-truncate" style="font-size: 0.98rem; line-height: 1.2;">Desa Sukomulyo</span>
                        </div>
                    </a>
                    <button type="button" class="btn-close d-lg-none flex-shrink-0" data-bs-dismiss="offcanvas" data-bs-target="#adminSidebar" aria-label="Tutup menu"></button>
                </div>

                <nav class="admin-sidebar-nav" aria-label="Menu Admin">
                    <div class="admin-nav-group-label">Layanan</div>
                    <a href="{{ route('admin.dashboard') }}" class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('admin.surat.index') }}" class="admin-nav-link {{ request()->routeIs('admin.surat.*') ? 'is-active' : '' }}">
                        E-Surat
                    </a>
                    <a href="{{ route('admin.lapor.index') }}" class="admin-nav-link {{ request()->routeIs('admin.lapor.*') ? 'is-active' : '' }}">
                        E-Lapor
                    </a>

                    <div class="admin-nav-group-label">Konten</div>
                    <a href="{{ route('admin.hero.index') }}" class="admin-nav-link {{ request()->routeIs('admin.hero.*') ? 'is-active' : '' }}">
                        Hero Beranda
                    </a>
                    <a href="{{ route('admin.berita.index') }}" class="admin-nav-link {{ request()->routeIs('admin.berita.*') ? 'is-active' : '' }}">
                        Berita &amp; Pengumuman
                    </a>
                    <a href="{{ route('admin.galeri.index') }}" class="admin-nav-link {{ request()->routeIs('admin.galeri.*') ? 'is-active' : '' }}">
                        Galeri
                    </a>
                    <a href="{{ route('admin.wisata.index') }}" class="admin-nav-link {{ request()->routeIs('admin.wisata.*') ? 'is-active' : '' }}">
                        Destinasi Wisata
                    </a>
                    <a href="{{ route('admin.umkm.index') }}" class="admin-nav-link {{ request()->routeIs('admin.umkm.*') ? 'is-active' : '' }}">
                        Katalog UMKM
                    </a>
                    <a href="{{ route('admin.karya.index') }}" class="admin-nav-link {{ request()->routeIs('admin.karya.*') ? 'is-active' : '' }}">
                        Karya &amp; Inovasi Warga
                    </a>

                    <div class="admin-nav-group-label">Pengaturan</div>
                    <a href="{{ route('admin.admins.index') }}" class="admin-nav-link {{ request()->routeIs('admin.admins.*') ? 'is-active' : '' }}">
                        Manajemen Admin
                    </a>
                    <a href="{{ route('admin.audit.index') }}" class="admin-nav-link {{ request()->routeIs('admin.audit.*') ? 'is-active' : '' }}">
                        Audit Log
                    </a>
                    <a href="{{ route('admin.password.edit') }}" class="admin-nav-link {{ request()->routeIs('admin.password.*') ? 'is-active' : '' }}">
                        Ganti Password
                    </a>
                </nav>

                <div class="admin-sidebar-footer">
                    <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="btn btn-gov-outline btn-sm w-100">
                        Lihat Situs &rarr;
                    </a>
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-gov-primary btn-sm w-100">Keluar</button>
                    </form>
                </div>
            </aside>

            {{-- Konten Utama --}}
            <div class="admin-content-wrap">
                <header class="admin-topbar">
                    <div class="d-flex align-items-center gap-2 gap-sm-3 min-w-0">
                        <button
                            type="button"
                            class="btn btn-gov-outline btn-sm d-lg-none flex-shrink-0"
                            data-bs-toggle="offcanvas"
                            data-bs-target="#adminSidebar"
                            aria-controls="adminSidebar"
                            aria-label="Buka menu admin">
                            Menu
                        </button>
                        <span class="small fw-semibold text-navy text-truncate">@yield('title', 'Panel Admin')</span>
                    </div>

                    <div class="d-flex align-items-center gap-2 gap-sm-3 flex-shrink-0">
                        <div class="text-end d-none d-sm-block">
                            <span class="d-block small fw-semibold text-navy lh-sm">{{ auth()->user()->name }}</span>
                            <span class="d-block text-muted-gov" style="font-size: 0.75rem;">{{ auth()->user()->email }}</span>
                        </div>
                        <form action="{{ route('admin.logout') }}" method="POST" class="d-inline d-lg-none">
                            @csrf
                            <button type="submit" class="btn btn-gov-primary btn-sm">Keluar</button>
                        </form>
                    </div>
                </header>

                <main class="admin-main">
                    @yield('content')
                </main>
            </div>
        </div>
    @else
        <header class="site-navbar gov-navbar">
            <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
                <a href="{{ route('home') }}" class="navbar-brand d-flex align-items-center gap-3 py-0">
                    <img src="{{ asset('images/logo/logo-ppu.png') }}" alt="Lambang Kabupaten Penajam Paser Utara" width="40" height="46" class="navbar-logo">
                    <span class="d-flex flex-column">
                        <span class="gov-brand-kicker">Panel Administrasi</span>
                        <span class="gov-brand-title">Pemerintah Desa Sukomulyo</span>
                    </span>
                </a>
                <a href="{{ route('home') }}" class="btn btn-gov-outline btn-sm">Lihat Website</a>
            </div>
        </header>

        <main class="py-5">
            @yield('content')
        </main>
    @endauth
</body>
</html>
