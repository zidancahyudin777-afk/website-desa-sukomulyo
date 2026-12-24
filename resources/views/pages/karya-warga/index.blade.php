@extends('layouts.app')

@section('title', 'Karya & Inovasi Warga')
@section('meta_description', 'Dokumentasi karya seni budaya, kerajinan tangan, dan gagasan inovatif warga Desa Suko Mulyo, Kecamatan Sepaku.')

@section('content')

    <x-page-header
        title="Karya & Inovasi Warga Desa Suko Mulyo"
        lead="Etalase kreativitas masyarakat, pelestarian seni budaya, kerajinan lokal, serta inovasi warga di Desa Suko Mulyo."
        :breadcrumbs="[['label' => 'Potensi Desa'], ['label' => 'Karya Warga']]"
    />

    <nav class="desa-subnav" aria-label="Navigasi potensi desa">
        <div class="container">
            <ul class="desa-subnav-list">
                <li><a href="{{ route('wisata.index') }}" class="desa-subnav-link">Destinasi Wisata</a></li>
                <li><a href="{{ route('umkm.index') }}" class="desa-subnav-link">Katalog UMKM</a></li>
                <li><a href="{{ route('karya.index') }}" class="desa-subnav-link is-active">Karya &amp; Inovasi Warga</a></li>
            </ul>
        </div>
    </nav>

    <section class="home-section" aria-labelledby="karya-title">
        <div class="container">
            <x-section-header
                eyebrow="Kreativitas Masyarakat"
                title="Galeri Karya & Budaya Lokal"
                id="karya-title" />

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 pb-4 mb-4 hairline-bottom">
                <div class="konten-filter-bar" role="toolbar" aria-label="Filter kategori karya warga" data-filter-group data-filter-target=".js-karya-item" data-filter-noun="karya">
                    @foreach ($kategoriList as $kat)
                        <button type="button" class="konten-filter-chip" data-filter="{{ $kat['slug'] }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">
                            {{ $kat['label'] }}
                        </button>
                    @endforeach
                </div>
                <span class="small fw-semibold text-muted-gov" data-filter-count>Menampilkan {{ count($items) }} karya</span>
            </div>

            <div class="row g-4">
                @foreach ($items as $i => $item)
                    <div class="col-12 col-lg-6 js-karya-item reveal" style="transition-delay: {{ min($i, 5) * 50 }}ms" data-category="{{ $item['kategori_slug'] }}">
                        <article class="potensi-hcard">
                            <div class="row g-0 h-100 align-items-stretch">
                                <div class="col-sm-5">
                                    <button type="button" class="potensi-hcard-trigger" data-lightbox="{{ $item['gambar'] }}" data-caption="{{ $item['judul'] }}" aria-label="Lihat karya {{ $item['judul'] }}">
                                        <img src="{{ $item['gambar'] }}" alt="{{ $item['judul'] }}" loading="lazy">
                                    </button>
                                </div>
                                <div class="col-sm-7">
                                    <div class="potensi-hcard-body">
                                        <span class="home-badge">{{ $item['kategori'] }}</span>
                                        <h3 class="potensi-hcard-title">{{ $item['judul'] }}</h3>
                                        <p class="potensi-hcard-desc">{{ $item['deskripsi'] }}</p>
                                        <div class="mt-auto d-flex flex-wrap align-items-center justify-content-between gap-2 w-100">
                                            <span class="home-meta-plain">{{ $item['kreator'] }}</span>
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
