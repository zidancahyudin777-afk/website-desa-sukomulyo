@extends('layouts.app')

@section('title', 'Destinasi Wisata Desa')
@section('meta_description', 'Informasi potensi destinasi wisata alam, wisata edukasi, dan wisata budaya di Desa Suko Mulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara.')

@section('content')

    <x-page-header
        title="Destinasi Wisata Desa Suko Mulyo"
        lead="Pengenalan potensi daya tarik wisata alam, edukasi lingkungan, dan ruang kegiatan budaya di Desa Suko Mulyo."
        :breadcrumbs="[['label' => 'Potensi Desa'], ['label' => 'Destinasi Wisata']]"
    />

    <nav class="desa-subnav" aria-label="Navigasi potensi desa">
        <div class="container">
            <ul class="desa-subnav-list">
                <li><a href="{{ route('wisata.index') }}" class="desa-subnav-link is-active">Destinasi Wisata</a></li>
                <li><a href="{{ route('umkm.index') }}" class="desa-subnav-link">Katalog UMKM</a></li>
                <li><a href="{{ route('karya.index') }}" class="desa-subnav-link">Karya &amp; Inovasi Warga</a></li>
            </ul>
        </div>
    </nav>

    <section class="home-section" aria-labelledby="wisata-title">
        <div class="container">
            <x-section-header
                eyebrow="Potensi Wilayah"
                title="Ragam Potensi Wisata Desa"
                id="wisata-title" />

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 pb-4 mb-4 hairline-bottom">
                <div class="konten-filter-bar" role="toolbar" aria-label="Filter kategori wisata" data-filter-group data-filter-target=".js-wisata-item" data-filter-noun="destinasi">
                    @foreach ($kategoriList as $kat)
                        <button type="button" class="konten-filter-chip" data-filter="{{ $kat['slug'] }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">
                            {{ $kat['label'] }}
                        </button>
                    @endforeach
                </div>
                <span class="small fw-semibold text-muted-gov" data-filter-count>Menampilkan {{ count($items) }} destinasi</span>
            </div>

            <div class="row g-4">
                @foreach ($items as $i => $item)
                    <div class="col-12 col-lg-6 js-wisata-item reveal" style="transition-delay: {{ min($i, 5) * 50 }}ms" data-category="{{ $item['kategori_slug'] }}">
                        <article class="potensi-hcard">
                            <div class="row g-0 h-100 align-items-stretch">
                                <div class="col-sm-5">
                                    <button type="button" class="potensi-hcard-trigger" data-lightbox="{{ $item['gambar'] }}" data-caption="{{ $item['judul'] }}" aria-label="Lihat foto {{ $item['judul'] }}">
                                        <img src="{{ $item['gambar'] }}" alt="{{ $item['judul'] }}" loading="lazy">
                                    </button>
                                </div>
                                <div class="col-sm-7">
                                    <div class="potensi-hcard-body">
                                        <span class="home-badge">{{ $item['kategori'] }}</span>
                                        <h3 class="potensi-hcard-title">{{ $item['judul'] }}</h3>
                                        <p class="potensi-hcard-desc">{{ $item['deskripsi'] }}</p>
                                        <div class="mt-auto d-flex flex-wrap align-items-center justify-content-between gap-2 w-100">
                                            <span class="home-meta-plain">{{ $item['lokasi'] }}</span>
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
