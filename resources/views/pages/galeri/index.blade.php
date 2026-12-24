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
                <li><a href="#galeri-foto" class="desa-subnav-link is-active">Galeri Foto</a></li>
            </ul>
        </div>
    </nav>

    <section id="galeri-foto" class="home-section" aria-labelledby="galeri-title">
        <div class="container">
            <x-section-header
                eyebrow="Arsip Visual Desa"
                title="Dokumentasi Kegiatan"
                id="galeri-title" />

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 pb-4 mb-4 hairline-bottom">
                <div class="konten-filter-bar" role="toolbar" aria-label="Filter kategori galeri" data-filter-group data-filter-target=".js-galeri-item" data-filter-noun="foto">
                    @foreach ($kategoriGaleri as $kat)
                        <button type="button" class="konten-filter-chip" data-filter="{{ $kat['slug'] }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">
                            {{ $kat['label'] }}
                        </button>
                    @endforeach
                </div>
                <span class="small fw-semibold text-muted-gov" data-filter-count>Menampilkan {{ count($galeri) }} foto</span>
            </div>

            <div class="row g-4">
                @forelse ($galeri as $i => $foto)
                    <div class="col-sm-6 col-lg-4 js-galeri-item reveal" style="transition-delay: {{ min($i, 5) * 50 }}ms" data-category="{{ $foto['kategori_slug'] }}">
                        <article class="galeri-card">
                            <button type="button" class="desa-gallery-trigger" data-lightbox="{{ $foto['gambar'] }}" data-caption="{{ $foto['judul'] }}" aria-label="Perbesar foto: {{ $foto['judul'] }}">
                                <img src="{{ $foto['gambar'] }}" alt="{{ $foto['judul'] }}" loading="lazy">
                                <span class="desa-gallery-zoom-badge">Perbesar</span>
                            </button>
                            <div class="desa-gallery-body">
                                <div class="mb-2">
                                    <span class="home-badge">{{ $foto['kategori_label'] }}</span>
                                </div>
                                <h3 class="h6 fw-semibold text-navy mb-2" style="font-size: 1rem;">{{ $foto['judul'] }}</h3>
                                <p class="galeri-card-desc">{{ $foto['keterangan'] }}</p>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <p class="home-empty">Dokumentasi kegiatan akan ditampilkan setelah foto resmi tersedia.</p>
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
