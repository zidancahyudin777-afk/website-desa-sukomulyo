<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Beranda') — Desa Sukomulyo</title>
    <meta name="description" content="@yield('meta_description', 'Portal Web Terpadu Pemerintah Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, Kalimantan Timur. Informasi publik, layanan E-Surat, dan E-Lapor.')">
    <meta name="keywords" content="@yield('meta_keywords', 'Desa Sukomulyo, Kecamatan Sepaku, Penajam Paser Utara, Kalimantan Timur, Pemerintah Desa, E-Surat, E-Lapor')">
    <meta name="author" content="Pemerintah Desa Sukomulyo">
    @hasSection('meta_robots')
        <meta name="robots" content="@yield('meta_robots')">
    @endif

    {{-- Open Graph Dasar --}}
    <meta property="og:locale" content="id_ID">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:url" content="{{ request()->url() }}">
    <meta property="og:title" content="@yield('title', 'Beranda') — Desa Sukomulyo">
    <meta property="og:description" content="@yield('meta_description', 'Portal Web Terpadu Pemerintah Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara.')">
    <meta property="og:image" content="@yield('og_image', asset('images/logo/logo-ppu.png'))">

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">

    {{-- Preload font self-hosted utama: Lora 700 (judul) & Plus Jakarta Sans 400 (isi) --}}
    <link rel="preload" href="{{ asset('fonts/lora-latin-700.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/plus-jakarta-sans-latin-400.woff2') }}" as="font" type="font/woff2" crossorigin>

    {{-- Aset Vite (CSS publik ter-scope di body.site-public, tanpa Google Fonts CDN) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="site-public">
    <a href="#main-content" class="skip-link">Langsung ke konten utama</a>

    {{-- Slot Header (Topbar & Navbar) --}}
    @hasSection('header')
        @yield('header')
    @else
        @includeIf('components.topbar')
        @includeIf('components.navbar')
    @endif

    {{-- Konten Utama --}}
    <main id="main-content" class="site-main">
        @yield('content')
    </main>

    {{-- Slot Footer --}}
    @hasSection('footer')
        @yield('footer')
    @else
        @includeIf('components.footer')
    @endif

    {{-- Tombol Kembali ke Atas --}}
    <button type="button" class="btn-back-to-top js-back-to-top" aria-label="Kembali ke atas">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
            <path fill-rule="evenodd" d="M7.646 4.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1-.708.708L8 5.707l-5.646 5.647a.5.5 0 0 1-.708-.708z"/>
        </svg>
    </button>

    @stack('scripts')
</body>
</html>

