@extends('layouts.app')

@section('title', 'Berita & Informasi Desa')
@section('meta_description', 'Berita kegiatan, informasi pemerintahan, pembangunan, sosial budaya, serta pengumuman resmi Pemerintah Desa Suko Mulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara.')

@include('pages.berita._data')

@php
    $beritaUtama = collect($daftarBerita)->firstWhere('is_utama', true) ?? ($daftarBerita[0] ?? null);
    $kategoriAktif = request()->query('kategori', 'all');
    $validKategoriSlugs = array_column($kategoriBeritaList, 'slug');
    if (!in_array($kategoriAktif, $validKategoriSlugs, true)) {
        $kategoriAktif = 'all';
    }
@endphp

@section('content')

    {{-- ================================================================
         1. PAGE HERO & BREADCRUMB
         ================================================================ --}}
    <x-page-header
        title="Berita & Informasi Pemerintah Desa Suko Mulyo"
        lead="Pusat publikasi kegiatan pemerintahan, pelaksanaan pembangunan, aktivitas kemasyarakatan, sosial budaya, serta pengumuman resmi bagi warga Desa Suko Mulyo, Kecamatan Sepaku."
        :breadcrumbs="[['label' => 'Berita & Informasi']]"
    />

    {{-- Sub-navigasi Halaman Berita & Galeri --}}
    <nav class="desa-subnav" aria-label="Navigasi bagian berita dan informasi">
        <div class="container">
            <ul class="desa-subnav-list">
                <li><a href="#berita-utama" class="desa-subnav-link is-active">Sorotan Utama</a></li>
                <li><a href="#daftar-berita" class="desa-subnav-link">Daftar Berita</a></li>
                <li><a href="#pengumuman-resmi" class="desa-subnav-link">Pengumuman Resmi</a></li>
                <li><a href="{{ route('galeri.index') }}" class="desa-subnav-link">Galeri Kegiatan Desa &rarr;</a></li>
            </ul>
        </div>
    </nav>

    {{-- ================================================================
         2. BERITA UTAMA (SOROTAN PUBLIKASI)
         ================================================================ --}}
    <section id="berita-utama" class="section-padding pb-4" aria-labelledby="sorotan-title">
        <div class="container">
            {{-- Pemberitahuan Status Konten Pratinjau / DEMO jika belum ada rilis resmi --}}
            @if (count($beritaImageFiles) === 0)
                <div class="desa-info-card mb-4 desa-reveal">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                        <span class="desa-info-card-kicker mb-0">Status Publikasi Berita</span>
                        <span class="desa-demo-badge">Mode Pratinjau (DEMO)</span>
                    </div>
                    <p class="desa-info-card-text mb-0">
                        Saat ini belum terdapat foto atau rilis berita di direktori <code>public/images/berita/</code>. Seluruh item berita di bawah ini merupakan <strong>konten contoh berlabel DEMO</strong> untuk menampilkan struktur halaman tanpa mengarang tanggal maupun peristiwa fiktif sebagai informasi resmi desa.
                    </p>
                </div>
            @endif

            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
                <div>
                    <span class="editorial-eyebrow">Sorotan Utama</span>
                    <h2 id="sorotan-title" class="editorial-title mb-0">Berita Utama Pemerintah Desa</h2>
                </div>
                <a href="{{ route('galeri.index') }}" class="btn btn-gov-outline">
                    Lihat Galeri Kegiatan
                </a>
            </div>

            @if ($beritaUtama)
                <article class="desa-news-main-card desa-reveal">
                    <div class="row g-0 align-items-stretch">
                        <div class="col-lg-7">
                            <a href="{{ route('berita.show', ['slug' => $beritaUtama['slug']]) }}" class="desa-news-thumb h-100 d-block border-bottom-0">
                                <img src="{{ $beritaUtama['gambar'] }}" alt="{{ $beritaUtama['judul'] }}">
                            </a>
                        </div>
                        <div class="col-lg-5 d-flex flex-column justify-content-between p-4 p-lg-5">
                            <div>
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                                    <span class="desa-news-badge">{{ $beritaUtama['kategori'] }}</span>
                                    @if (!empty($beritaUtama['is_demo']))
                                        <span class="desa-demo-badge">DEMO</span>
                                    @endif
                                    <span class="small text-muted-gov">{{ $beritaUtama['tanggal'] }}</span>
                                </div>

                                <h3 class="h3 font-editorial mb-3">
                                    <a href="{{ route('berita.show', ['slug' => $beritaUtama['slug']]) }}" class="text-navy text-decoration-none">
                                        {{ $beritaUtama['judul'] }}
                                    </a>
                                </h3>

                                <p class="text-muted-gov mb-4">
                                    {{ $beritaUtama['ringkasan'] }}
                                </p>
                            </div>

                            <div class="pt-3 hairline-top d-flex flex-wrap align-items-center justify-content-between gap-2">
                                <span class="small text-muted-gov">{{ $beritaUtama['penulis'] }}</span>
                                <a href="{{ route('berita.show', ['slug' => $beritaUtama['slug']]) }}" class="editorial-link">
                                    <span>Baca Selengkapnya</span>
                                    <span class="editorial-link-arrow" aria-hidden="true">&rarr;</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </article>
            @endif
        </div>
    </section>

    {{-- ================================================================
         3. DAFTAR BERITA TERBARU & FILTER KATEGORI
         ================================================================ --}}
    <section id="daftar-berita" class="section-padding pt-4" aria-labelledby="daftar-berita-title">
        <div class="container">
            <div class="row g-4 align-items-end mb-4">
                <div class="col-lg-7">
                    <span class="editorial-eyebrow">Indeks Publikasi</span>
                    <h2 id="daftar-berita-title" class="editorial-title mb-0">Daftar Berita &amp; Artikel Terbaru</h2>
                </div>
                <div class="col-lg-5 text-lg-end">
                    <span class="small fw-semibold text-muted-gov" data-filter-count>
                        Menampilkan {{ count($daftarBerita) }} berita
                    </span>
                </div>
            </div>

            {{-- Filter Kategori Berita --}}
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 pb-4 mb-4 hairline-bottom">
                <div class="desa-filter-bar" role="toolbar" aria-label="Filter kategori berita" data-filter-group data-filter-target=".js-berita-item" data-filter-noun="berita">
                    @foreach ($kategoriBeritaList as $kat)
                        <button
                            type="button"
                            class="desa-filter-btn"
                            data-filter="{{ $kat['slug'] }}"
                            aria-pressed="{{ $kategoriAktif === $kat['slug'] ? 'true' : 'false' }}">
                            {{ $kat['label'] }}
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Grid Kartu Berita --}}
            <div class="row g-4">
                @forelse ($daftarBerita as $berita)
                    <div class="col-md-6 col-lg-4 js-berita-item desa-reveal" data-category="{{ $berita['kategori_slug'] }}">
                        <article class="desa-news-card">
                            <a href="{{ route('berita.show', ['slug' => $berita['slug']]) }}" class="desa-news-card-thumb">
                                <img src="{{ $berita['gambar'] }}" alt="{{ $berita['judul'] }}" loading="lazy">
                            </a>

                            <div class="desa-news-card-body">
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                    <span class="desa-news-badge">{{ $berita['kategori'] }}</span>
                                    @if (!empty($berita['is_demo']))
                                        <span class="desa-demo-badge">DEMO</span>
                                    @endif
                                </div>

                                <div class="small text-muted-gov mb-2">
                                    <span>{{ $berita['tanggal'] }}</span>
                                </div>

                                <h3 class="desa-news-card-title">
                                    <a href="{{ route('berita.show', ['slug' => $berita['slug']]) }}">
                                        {{ $berita['judul'] }}
                                    </a>
                                </h3>

                                <p class="small text-muted-gov mb-3">
                                    {{ $berita['ringkasan'] }}
                                </p>

                                <div class="desa-news-card-footer">
                                    <span class="small text-muted-gov">Artikel Desa</span>
                                    <a href="{{ route('berita.show', ['slug' => $berita['slug']]) }}" class="editorial-link">
                                        <span>Baca Selengkapnya</span>
                                        <span class="editorial-link-arrow" aria-hidden="true">&rarr;</span>
                                    </a>
                                </div>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="desa-info-card text-center py-5">
                            <span class="desa-info-card-kicker">Belum Ada Publikasi</span>
                            <h3 class="h5 text-navy mb-2">Daftar Berita Masih Kosong</h3>
                            <p class="desa-info-card-text mx-auto" style="max-width: 34rem;">
                                Publikasi berita kegiatan Pemerintah Desa Suko Mulyo akan ditampilkan pada halaman ini setelah diterbitkan.
                            </p>
                        </div>
                    </div>
                @endforelse
            </div>

            {{-- Navigasi Pagination --}}
            <nav class="mt-5 pt-3 d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3" aria-label="Navigasi halaman daftar berita">
                <span class="small text-muted-gov">
                    Halaman <strong>1</strong> dari <strong>1</strong> ({{ count($daftarBerita) }} publikasi)
                </span>
                <ul class="desa-pagination">
                    <li>
                        <span class="desa-page-link is-disabled" aria-disabled="true">&larr; Sebelumnya</span>
                    </li>
                    <li>
                        <a href="{{ route('berita.index') }}" class="desa-page-link is-active" aria-current="page">1</a>
                    </li>
                    <li>
                        <span class="desa-page-link is-disabled" aria-disabled="true">Berikutnya &rarr;</span>
                    </li>
                </ul>
            </nav>
        </div>
    </section>

    {{-- ================================================================
         4. BAGIAN PENGUMUMAN RESMI DESA
         ================================================================ --}}
    <section id="pengumuman-resmi" class="section-padding bg-surface hairline-top hairline-bottom" aria-labelledby="pengumuman-title">
        <div class="container">
            <div class="row g-4 align-items-end mb-5">
                <div class="col-lg-7">
                    <span class="editorial-eyebrow">Papan Informasi Warga</span>
                    <h2 id="pengumuman-title" class="editorial-title mb-0">Pengumuman Resmi Pemerintah Desa</h2>
                </div>
                <div class="col-lg-5">
                    <p class="text-muted-gov mb-0">
                        Edaran pelayanan administrasi, pemberitahuan jadwal kegiatan desa, serta informasi penting bagi masyarakat Desa Suko Mulyo.
                    </p>
                </div>
            </div>

            <div class="row g-4">
                @foreach ($daftarPengumumanResmi as $edaran)
                    <div class="col-lg-4 desa-reveal">
                        <article class="desa-info-card d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                                    <span class="desa-news-badge">{{ $edaran['kategori'] }}</span>
                                    <span class="desa-demo-badge">{{ $edaran['status'] }}</span>
                                </div>

                                <h3 class="h5 text-navy mb-2">
                                    <a href="{{ route('berita.show', ['slug' => $edaran['slug']]) }}" class="text-navy text-decoration-none">
                                        {{ $edaran['judul'] }}
                                    </a>
                                </h3>

                                <p class="small text-muted-gov mb-4">
                                    {{ $edaran['ringkasan'] }}
                                </p>
                            </div>

                            <div class="pt-3 hairline-top d-flex align-items-center justify-content-between">
                                <span class="small fw-semibold text-muted-gov">Kode: {{ $edaran['kode'] }}</span>
                                <a href="{{ route('berita.show', ['slug' => $edaran['slug']]) }}" class="editorial-link">
                                    <span>Detail Edaran</span>
                                    <span class="editorial-link-arrow" aria-hidden="true">&rarr;</span>
                                </a>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================================================================
         5. PINTASAN MENUJU GALERI KEGIATAN DESA
         ================================================================ --}}
    <section class="section-padding-sm" aria-labelledby="galeri-cta-title">
        <div class="container">
            <div class="desa-info-card p-4 p-lg-5 desa-reveal">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-8">
                        <span class="editorial-eyebrow">Arsip Visual Desa</span>
                        <h2 id="galeri-cta-title" class="h3 font-editorial text-navy mb-2">
                            Galeri Dokumentasi Kegiatan Desa Suko Mulyo
                        </h2>
                        <p class="text-muted-gov mb-0">
                            Telusuri dokumentasi foto kegiatan penyelenggaraan pemerintahan desa, gotong royong masyarakat, pembangunan infrastruktur, serta kegiatan sosial dan budaya.
                        </p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a href="{{ route('galeri.index') }}" class="btn btn-gov-primary">
                            Buka Galeri Kegiatan &rarr;
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
