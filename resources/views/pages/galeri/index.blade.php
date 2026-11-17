@extends('layouts.app')

@section('title', 'Galeri Kegiatan Desa')
@section('meta_description', 'Galeri dokumentasi kegiatan Pemerintah Desa Suko Mulyo: pemerintahan desa, kegiatan masyarakat, pembangunan, serta sosial dan budaya di Kecamatan Sepaku.')

@section('content')

    <x-page-header
        title="Galeri Kegiatan Desa Suko Mulyo"
        lead="Dokumentasi kegiatan pemerintahan desa, kegiatan masyarakat, pembangunan, serta sosial dan budaya di Desa Suko Mulyo, Kecamatan Sepaku."
        :breadcrumbs="[['label' => 'Berita & Informasi', 'url' => route('berita.index')], ['label' => 'Galeri Kegiatan']]"
    />

    <nav class="desa-subnav" aria-label="Navigasi galeri">
        <div class="container">
            <ul class="desa-subnav-list">
                <li><a href="{{ route('berita.index') }}" class="desa-subnav-link">&larr; Berita &amp; Informasi</a></li>
                <li><a href="#galeri-foto" class="desa-subnav-link">Galeri Foto</a></li>
            </ul>
        </div>
    </nav>

    <section id="galeri-foto" class="section-padding" aria-labelledby="galeri-title">
        <div class="container">
            @unless ($adaFotoAsli)
                <div class="desa-info-card mb-4 desa-reveal">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                        <span class="desa-info-card-kicker mb-0">Status Dokumentasi</span>
                        <span class="desa-demo-badge">Mode Pratinjau (DEMO)</span>
                    </div>
                    <p class="desa-info-card-text mb-0">
                        Foto dokumentasi asli belum diunggah ke <code>public/images/berita/</code>. Kartu di bawah ini adalah <strong>slot contoh berlabel DEMO</strong>, bukan dokumentasi kegiatan desa yang sebenarnya.
                    </p>
                </div>
            @endunless

            <div class="row g-4 align-items-end mb-4">
                <div class="col-lg-7">
                    <span class="editorial-eyebrow">Arsip Visual Desa</span>
                    <h2 id="galeri-title" class="editorial-title mb-0">Dokumentasi Kegiatan</h2>
                </div>
                <div class="col-lg-5 text-lg-end">
                    <span class="small fw-semibold text-muted-gov" data-filter-count>Menampilkan {{ count($galeri) }} foto</span>
                </div>
            </div>

            <div class="pb-4 mb-4 hairline-bottom">
                <div class="desa-filter-bar" role="toolbar" aria-label="Filter kategori galeri" data-filter-group data-filter-target=".js-galeri-item" data-filter-noun="foto">
                    @foreach ($kategoriGaleri as $kat)
                        <button type="button" class="desa-filter-btn" data-filter="{{ $kat['slug'] }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">
                            {{ $kat['label'] }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="row g-4">
                @forelse ($galeri as $foto)
                    <div class="col-sm-6 col-lg-4 js-galeri-item desa-reveal" data-category="{{ $foto['kategori_slug'] }}">
                        <article class="desa-gallery-card">
                            <button type="button" class="desa-gallery-trigger" data-lightbox="{{ $foto['gambar'] }}" data-caption="{{ $foto['judul'] }}{{ empty($foto['is_real_photo']) ? ' (DEMO – bukan dokumentasi asli)' : '' }}" aria-label="Perbesar foto: {{ $foto['judul'] }}">
                                <img src="{{ $foto['gambar'] }}" alt="{{ $foto['judul'] }}" loading="lazy">
                                <span class="desa-gallery-zoom-badge">Perbesar</span>
                            </button>
                            <div class="desa-gallery-body">
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                    <span class="desa-news-badge">{{ $foto['kategori_label'] }}</span>
                                    @if (empty($foto['is_real_photo']))
                                        <span class="desa-demo-badge">DEMO</span>
                                    @endif
                                </div>
                                <h3 class="h6 fw-bold text-navy mb-2">{{ $foto['judul'] }}</h3>
                                <p class="small text-muted-gov mb-0">{{ $foto['keterangan'] }}</p>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="desa-info-card text-center py-5">
                            <span class="desa-info-card-kicker">Belum Ada Dokumentasi</span>
                            <h3 class="h5 text-navy mb-2">Galeri Masih Kosong</h3>
                            <p class="desa-info-card-text mx-auto" style="max-width: 34rem;">Dokumentasi kegiatan akan ditampilkan setelah foto resmi tersedia.</p>
                        </div>
                    </div>
                @endforelse
            </div>

            <div class="mt-5 pt-3 text-center">
                <a href="{{ route('berita.index') }}" class="btn btn-gov-outline">&larr; Kembali ke Berita &amp; Informasi</a>
            </div>
        </div>
    </section>

    <x-lightbox-dialog />

@endsection
