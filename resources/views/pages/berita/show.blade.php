@extends('layouts.app')

@include('pages.berita._data')

@php
    $safeSlug = isset($slug) ? preg_replace('/[^a-z0-9-]/', '', strtolower((string) $slug)) : '';
    $artikel = collect($daftarBerita)->firstWhere('slug', $safeSlug);

    if (!$artikel) {
        $judulFallback = ucwords(str_replace('-', ' ', $safeSlug ?: 'detail-publikasi-desa'));
        $artikel = [
            'slug' => $safeSlug ?: 'detail-publikasi-desa',
            'judul' => $judulFallback,
            'kategori' => 'Pemerintahan',
            'kategori_slug' => 'pemerintahan',
            'tanggal' => 'Contoh Publikasi (DEMO)',
            'is_demo' => true,
            'penulis' => 'Pengelola Sistem Informasi Desa Suko Mulyo',
            'sumber' => 'Pratinjau Artikel Portal Pemerintah Desa Suko Mulyo',
            'gambar' => $getBeritaPhoto(0) ?? $makeSvgPlaceholder('INFORMASI DESA', $judulFallback, 'Desa Suko Mulyo • Kecamatan Sepaku'),
            'ringkasan' => 'Halaman pratinjau detail berita pada portal resmi Pemerintah Desa Suko Mulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara.',
            'isi' => [
                'Halaman ini merupakan tampilan detail artikel berstatus DEMO pada portal resmi Pemerintah Desa Suko Mulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara.',
                'Untuk menjaga akurasi informasi publik, isi berita, tanggal kegiatan, dan kutipan resmi hanya akan dipublikasikan berdasarkan rilis arsip resmi Pemerintah Desa Suko Mulyo.',
            ],
            'catatan_resmi' => 'Konten ini berstatus DEMO (Contoh Struktur Halaman Detail Berita).',
        ];
    }

    $beritaTerkait = collect($daftarBerita)
        ->reject(fn ($item) => $item['slug'] === $artikel['slug'])
        ->take(3)
        ->values()
        ->all();
@endphp

@section('title', $artikel['judul'])
@section('meta_description', $artikel['ringkasan'])

@section('content')

    {{-- ================================================================
         1. PAGE HERO & BREADCRUMB
         ================================================================ --}}
    <x-page-header
        :title="$artikel['judul']"
        :lead="$artikel['ringkasan']"
        :breadcrumbs="[
            ['label' => 'Berita & Informasi', 'url' => route('berita.index')],
            ['label' => $artikel['kategori']],
        ]"
    />

    {{-- Sub-navigasi Halaman Detail Berita --}}
    <nav class="desa-subnav" aria-label="Navigasi halaman detail berita">
        <div class="container">
            <ul class="desa-subnav-list">
                <li>
                    <a href="{{ route('berita.index') }}" class="desa-subnav-link">
                        &larr; Kembali ke Daftar Berita
                    </a>
                </li>
                <li>
                    <a href="#isi-berita" class="desa-subnav-link is-active">Isi Berita</a>
                </li>
                <li>
                    <a href="#berita-terkait" class="desa-subnav-link">Berita Terkait</a>
                </li>
                <li>
                    <a href="{{ route('galeri.index') }}" class="desa-subnav-link">Galeri Kegiatan Desa</a>
                </li>
            </ul>
        </div>
    </nav>

    {{-- ================================================================
         2. KONTEN UTAMA DETAIL BERITA
         ================================================================ --}}
    <section id="isi-berita" class="section-padding" aria-labelledby="artikel-heading">
        <div class="container">
            <div class="row g-4 g-lg-5 align-items-start">
                {{-- Kolom Kiri: Artikel Utama --}}
                <div class="col-lg-8 desa-reveal">
                    <article class="desa-article-card">
                        {{-- Gambar Utama --}}
                        <div class="desa-article-hero">
                            <img src="{{ $artikel['gambar'] }}" alt="{{ $artikel['judul'] }}">
                        </div>

                        <div class="desa-article-body">
                            {{-- Kategori, Status DEMO & Tanggal Publikasi --}}
                            <div class="d-flex flex-wrap align-items-center gap-2 pb-3 mb-4 hairline-bottom">
                                <span class="desa-news-badge">{{ $artikel['kategori'] }}</span>
                                @if (!empty($artikel['is_demo']))
                                    <span class="desa-demo-badge">DEMO • Contoh Publikasi</span>
                                @endif
                                <span class="small text-muted-gov ms-sm-auto">
                                    Dipublikasikan: <strong>{{ $artikel['tanggal'] }}</strong>
                                </span>
                            </div>

                            {{-- Judul Artikel di dalam Konten --}}
                            <h2 id="artikel-heading" class="h3 font-editorial text-navy mb-4">
                                {{ $artikel['judul'] }}
                            </h2>

                            {{-- Isi Berita --}}
                            <div class="desa-article-content">
                                @foreach ($artikel['isi'] as $paragraf)
                                    <p>{{ $paragraf }}</p>
                                @endforeach
                            </div>

                            {{-- Catatan Keterangan Sumber / Status DEMO --}}
                            @if (!empty($artikel['catatan_resmi']))
                                <div class="desa-article-callout">
                                    <span class="desa-info-card-kicker d-block mb-1">Keterangan Informasi Publik</span>
                                    <p class="small text-muted-gov mb-0">
                                        {{ $artikel['catatan_resmi'] }}
                                    </p>
                                </div>
                            @endif

                            {{-- Informasi Penulis / Sumber & Tombol Kembali --}}
                            <div class="pt-4 mt-4 hairline-top d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                                <div>
                                    <span class="d-block small text-muted-gov">
                                        Penulis / Pengelola: <strong class="text-navy">{{ $artikel['penulis'] }}</strong>
                                    </span>
                                    <span class="d-block small text-muted-gov">
                                        Sumber: <span>{{ $artikel['sumber'] }}</span>
                                    </span>
                                </div>

                                <div class="d-flex flex-wrap gap-2">
                                    <a href="{{ route('berita.index') }}" class="btn btn-gov-primary">
                                        &larr; Kembali ke Daftar Berita
                                    </a>
                                </div>
                            </div>
                        </div>
                    </article>
                </div>

                {{-- Kolom Kanan: Sidebar Informasi Sumber, Kategori & Pengumuman --}}
                <div class="col-lg-4 desa-reveal">
                    {{-- Kartu Informasi Publikasi --}}
                    <div class="desa-table-card mb-4">
                        <table class="table mb-0">
                            <thead>
                                <tr>
                                    <th colspan="2">Metadata Publikasi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-muted-gov" style="width: 40%;">Kategori</td>
                                    <td class="fw-semibold text-navy">{{ $artikel['kategori'] }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted-gov">Tanggal</td>
                                    <td class="fw-medium">{{ $artikel['tanggal'] }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted-gov">Penulis</td>
                                    <td class="fw-medium">{{ $artikel['penulis'] }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted-gov">Sumber</td>
                                    <td class="fw-medium">{{ $artikel['sumber'] }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted-gov">Status</td>
                                    <td>
                                        <span class="desa-demo-badge">DEMO • Pratinjau</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    {{-- Daftar Kategori Berita --}}
                    <div class="desa-info-card mb-4">
                        <span class="desa-info-card-kicker d-block">Telusuri Kategori</span>
                        <h3 class="h5 text-navy mb-3">Kategori Berita Desa</h3>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach ($kategoriBeritaList as $kat)
                                <a
                                    href="{{ $kat['slug'] === 'all' ? route('berita.index') : route('berita.index', ['kategori' => $kat['slug']]) }}#daftar-berita"
                                    class="desa-filter-btn text-decoration-none {{ $artikel['kategori_slug'] === $kat['slug'] ? 'is-active' : '' }}">
                                    {{ $kat['label'] }}
                                </a>
                            @endforeach
                        </div>
                    </div>

                    {{-- Pintasan ke Galeri Kegiatan --}}
                    <div class="home-office">
                        <span class="desa-info-card-kicker d-block">Dokumentasi Visual</span>
                        <h3 class="h5 text-navy mb-2">Galeri Kegiatan Desa</h3>
                        <p class="small text-muted-gov mb-3">
                            Lihat dokumentasi foto kegiatan pemerintahan, pembangunan, kemasyarakatan, serta sosial budaya Desa Suko Mulyo.
                        </p>
                        <a href="{{ route('galeri.index') }}" class="btn btn-gov-outline w-100">
                            Buka Galeri Kegiatan &rarr;
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================================================================
         3. BERITA TERKAIT
         ================================================================ --}}
    <section id="berita-terkait" class="section-padding bg-surface hairline-top" aria-labelledby="terkait-title">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-5">
                <div>
                    <span class="editorial-eyebrow">Bacaan Selanjutnya</span>
                    <h2 id="terkait-title" class="editorial-title mb-0">Berita &amp; Informasi Terkait</h2>
                </div>
                <a href="{{ route('berita.index') }}" class="editorial-link">
                    <span>Lihat Semua Berita</span>
                    <span class="editorial-link-arrow" aria-hidden="true">&rarr;</span>
                </a>
            </div>

            <div class="row g-4">
                @foreach ($beritaTerkait as $item)
                    <div class="col-md-6 col-lg-4 desa-reveal">
                        <article class="desa-news-card">
                            <a href="{{ route('berita.show', ['slug' => $item['slug']]) }}" class="desa-news-card-thumb">
                                <img src="{{ $item['gambar'] }}" alt="{{ $item['judul'] }}" loading="lazy">
                            </a>

                            <div class="desa-news-card-body">
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                    <span class="desa-news-badge">{{ $item['kategori'] }}</span>
                                    @if (!empty($item['is_demo']))
                                        <span class="desa-demo-badge">DEMO</span>
                                    @endif
                                </div>

                                <div class="small text-muted-gov mb-2">
                                    <span>{{ $item['tanggal'] }}</span>
                                </div>

                                <h3 class="desa-news-card-title">
                                    <a href="{{ route('berita.show', ['slug' => $item['slug']]) }}">
                                        {{ $item['judul'] }}
                                    </a>
                                </h3>

                                <p class="small text-muted-gov mb-3">
                                    {{ $item['ringkasan'] }}
                                </p>

                                <div class="desa-news-card-footer">
                                    <span class="small text-muted-gov">{{ $item['kategori'] }}</span>
                                    <a href="{{ route('berita.show', ['slug' => $item['slug']]) }}" class="editorial-link">
                                        <span>Baca Selengkapnya</span>
                                        <span class="editorial-link-arrow" aria-hidden="true">&rarr;</span>
                                    </a>
                                </div>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

@endsection
