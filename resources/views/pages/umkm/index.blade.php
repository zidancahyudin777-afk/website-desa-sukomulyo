@extends('layouts.app')

@section('title', 'Katalog UMKM Desa')
@section('meta_description', 'Direktori usaha mikro, kecil, dan menengah (UMKM) masyarakat Desa Suko Mulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara.')

@section('content')

    <x-page-header
        title="Katalog UMKM Desa Suko Mulyo"
        lead="Direktori produk usaha mikro masyarakat, olahan pangan, hasil pertanian, dan kerajinan warga Desa Suko Mulyo."
        :breadcrumbs="[['label' => 'Potensi Desa'], ['label' => 'Katalog UMKM']]"
    />

    <nav class="desa-subnav" aria-label="Navigasi potensi desa">
        <div class="container">
            <ul class="desa-subnav-list">
                <li><a href="{{ route('wisata.index') }}" class="desa-subnav-link">Destinasi Wisata</a></li>
                <li><a href="{{ route('umkm.index') }}" class="desa-subnav-link is-active">Katalog UMKM</a></li>
                <li><a href="{{ route('karya.index') }}" class="desa-subnav-link">Karya &amp; Inovasi Warga</a></li>
            </ul>
        </div>
    </nav>

    <section class="home-section" aria-labelledby="umkm-title">
        <div class="container">
            <x-section-header
                eyebrow="Ekonomi Kerakyatan"
                title="Produk & Usaha Warga"
                id="umkm-title" />

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 pb-4 mb-4 hairline-bottom">
                <div class="konten-filter-bar" role="toolbar" aria-label="Filter kategori UMKM" data-filter-group data-filter-target=".js-umkm-item" data-filter-noun="produk">
                    @foreach ($kategoriList as $kat)
                        <button type="button" class="konten-filter-chip" data-filter="{{ $kat['slug'] }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">
                            {{ $kat['label'] }}
                        </button>
                    @endforeach
                </div>
                <span class="small fw-semibold text-muted-gov" data-filter-count>Menampilkan {{ count($items) }} produk</span>
            </div>

            <div class="row g-4">
                @foreach ($items as $i => $item)
                    <div class="col-12 col-lg-6 js-umkm-item reveal" style="transition-delay: {{ min($i, 5) * 50 }}ms" data-category="{{ $item['kategori_slug'] }}">
                        <article class="potensi-hcard">
                            <div class="row g-0 h-100 align-items-stretch">
                                <div class="col-sm-5">
                                    <button type="button" class="potensi-hcard-trigger" data-lightbox="{{ $item['gambar'] }}" data-caption="{{ $item['judul'] }}" aria-label="Lihat produk {{ $item['judul'] }}">
                                        <img src="{{ $item['gambar'] }}" alt="{{ $item['judul'] }}" loading="lazy">
                                    </button>
                                </div>
                                <div class="col-sm-7">
                                    <div class="potensi-hcard-body">
                                        <span class="home-badge">{{ $item['kategori'] }}</span>
                                        <h3 class="potensi-hcard-title">{{ $item['judul'] }}</h3>
                                        <p class="potensi-hcard-desc">{{ $item['deskripsi'] }}</p>
                                        <div class="mt-auto d-flex flex-wrap align-items-center justify-content-between gap-2 w-100">
                                            <span class="home-meta-plain">{{ $item['pelaku'] }}</span>
                                            <button type="button" class="btn btn-link p-0 home-text-link border-0" data-lightbox="{{ $item['gambar'] }}" data-caption="{{ $item['judul'] }}">
                                                <span>Lihat</span>
                                                <span aria-hidden="true">&rarr;</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <x-lightbox-dialog />

@endsection
