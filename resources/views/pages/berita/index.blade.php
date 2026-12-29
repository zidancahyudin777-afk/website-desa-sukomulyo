@extends('layouts.app')

@section('title', 'Berita & Informasi Desa')
@section('meta_description', 'Berita kegiatan, informasi pemerintahan, pembangunan, sosial budaya, serta pengumuman resmi Pemerintah Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara.')

@section('content')

    <x-page-header
        title="Berita & Informasi Pemerintah Desa Sukomulyo"
        lead="Pusat publikasi kegiatan pemerintahan, pelaksanaan pembangunan, aktivitas kemasyarakatan, sosial budaya, serta pengumuman resmi bagi warga Desa Sukomulyo."
        :breadcrumbs="[['label' => 'Berita & Informasi']]"
    />

    <nav class="desa-subnav" aria-label="Navigasi bagian berita dan informasi">
        <div class="container">
            <ul class="desa-subnav-list">
                <li><a href="#berita-utama" class="desa-subnav-link is-active">Sorotan Utama</a></li>
                <li><a href="#daftar-berita" class="desa-subnav-link">Daftar Berita</a></li>
                <li><a href="#pengumuman-resmi" class="desa-subnav-link">Pengumuman Resmi</a></li>
                <li><a href="{{ route('galeri.index') }}" class="desa-subnav-link">Galeri Kegiatan</a></li>
            </ul>
        </div>
    </nav>

    {{-- 1. SOROTAN UTAMA (Editorial Split 7/12 + 5/12) --}}
    <section id="berita-utama" class="home-section pb-4" aria-labelledby="sorotan-title">
        <div class="container">
            <x-section-header
                eyebrow="Sorotan Utama"
                title="Berita Utama Pemerintah Desa"
                id="sorotan-title"
                :href="route('galeri.index')"
                linkLabel="Lihat Galeri Kegiatan" />

            @if ($beritaUtama)
                @php
                    $pendamping = collect($paginator->items())
                        ->reject(fn ($b) => $b['slug'] === $beritaUtama['slug'])
                        ->take(2);
                    $utamaHasFoto = ! str_starts_with((string) $beritaUtama['gambar'], 'data:image/svg+xml');
                @endphp
                <div class="row g-4 g-lg-5">
                    <div class="col-lg-7 reveal">
                        <article class="home-feature {{ $utamaHasFoto ? '' : 'is-text-only' }}">
                            @if ($utamaHasFoto)
                                <a href="{{ route('berita.show', ['slug' => $beritaUtama['slug']]) }}" class="home-feature-media" tabindex="-1" aria-hidden="true">
                                    <img src="{{ $beritaUtama['gambar'] }}" alt="" loading="eager">
                                </a>
                            @endif
                            <div class="home-meta">
                                <span class="home-badge">{{ $beritaUtama['kategori'] }}</span>
                                <span>{{ $beritaUtama['tanggal'] }}</span>
                            </div>
                            <h3 class="home-feature-title">
                                <a href="{{ route('berita.show', ['slug' => $beritaUtama['slug']]) }}">
                                    {{ $beritaUtama['judul'] }}
                                </a>
                            </h3>
                            @if (! $utamaHasFoto && ! empty($beritaUtama['ringkasan']))
                                <p class="home-feature-excerpt">{{ $beritaUtama['ringkasan'] }}</p>
                            @endif
                            <a href="{{ route('berita.show', ['slug' => $beritaUtama['slug']]) }}" class="home-text-link">
                                Baca selengkapnya
                            </a>
                        </article>
                    </div>

                    <div class="col-lg-5">
                        <ul class="home-news-list list-unstyled mb-0">
                            @foreach ($pendamping as $i => $item)
                                @php
                                    $itemHasFoto = ! str_starts_with((string) $item['gambar'], 'data:image/svg+xml');
                                @endphp
                                <li class="reveal" style="transition-delay: {{ ($i + 1) * 50 }}ms">
                                    <article class="home-news-item {{ $itemHasFoto ? '' : 'is-text-only' }}">
                                        @if ($itemHasFoto)
                                            <div class="home-news-thumb">
                                                <img src="{{ $item['gambar'] }}" alt="" loading="lazy">
                                            </div>
                                        @endif
                                        <div class="home-news-body">
                                            @if (! $itemHasFoto)
                                                <span class="home-news-kicker">{{ $item['kategori'] }}</span>
                                            @endif
                                            <h3 class="home-news-title">
                                                <a href="{{ route('berita.show', ['slug' => $item['slug']]) }}" class="stretched-link">
                                                    {{ $item['judul'] }}
                                                </a>
                                            </h3>
                                            <span class="home-meta-plain">{{ $item['tanggal'] }}</span>
                                        </div>
                                    </article>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- 2. DAFTAR BERITA (Horizontal List + Filter Chips) --}}
    <section id="daftar-berita" class="home-section pt-4" aria-labelledby="daftar-berita-title">
        <div class="container">
            <x-section-header
                eyebrow="Indeks Publikasi"
                title="Daftar Berita & Artikel Terbaru"
                id="daftar-berita-title" />

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 pb-4 mb-2">
                <nav class="konten-filter-bar" aria-label="Filter kategori berita">
                    @foreach ($kategoriList as $kat)
                        <a
                            href="{{ $kat['slug'] === 'all' ? route('berita.index') : route('berita.index', ['kategori' => $kat['slug']]) }}#daftar-berita"
                            class="konten-filter-chip {{ $kategoriAktif === $kat['slug'] ? 'is-active' : '' }}"
                            aria-pressed="{{ $kategoriAktif === $kat['slug'] ? 'true' : 'false' }}"
                            @if ($kategoriAktif === $kat['slug']) aria-current="page" @endif>
                            {{ $kat['label'] }}
                        </a>
                    @endforeach
                </nav>
                <span class="small text-muted-gov">
                    Menampilkan {{ $paginator->count() }} dari {{ $paginator->total() }} berita
                </span>
            </div>

            <div class="berita-list">
                @forelse ($paginator->items() as $i => $berita)
                    @php
                        $beritaHasFoto = ! str_starts_with((string) $berita['gambar'], 'data:image/svg+xml');
                    @endphp
                    <article class="berita-list-item {{ $beritaHasFoto ? '' : 'is-text-only' }} reveal" style="transition-delay: {{ min($i, 5) * 50 }}ms">
                        @if ($beritaHasFoto)
                            <a href="{{ route('berita.show', ['slug' => $berita['slug']]) }}" class="berita-list-thumb" tabindex="-1" aria-hidden="true">
                                <img src="{{ $berita['gambar'] }}" alt="" loading="lazy">
                            </a>
                        @endif
                        <div>
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <span class="home-badge">{{ $berita['kategori'] }}</span>
                                <span class="home-meta-plain">{{ $berita['tanggal'] }}</span>
                            </div>
                            <h3 class="berita-list-title">
                                <a href="{{ route('berita.show', ['slug' => $berita['slug']]) }}">
                                    {{ $berita['judul'] }}
                                </a>
                            </h3>
                            <p class="berita-list-excerpt">{{ $berita['ringkasan'] }}</p>
                            <a href="{{ route('berita.show', ['slug' => $berita['slug']]) }}" class="home-text-link">
                                Baca selengkapnya
                            </a>
                        </div>
                    </article>
                @empty
                    <p class="home-empty">Daftar berita pada kategori ini masih kosong.</p>
                @endforelse
            </div>

            @if ($paginator->total() > 0)
                <nav class="mt-4 pt-3 d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3" aria-label="Navigasi halaman daftar berita">
                    <span class="small text-muted-gov">
                        Halaman <strong>{{ $paginator->currentPage() }}</strong> dari <strong>{{ $paginator->lastPage() }}</strong> ({{ $paginator->total() }} publikasi)
                    </span>
                    @if ($paginator->hasPages())
                        <ul class="desa-pagination">
                            <li>
                                @if ($paginator->onFirstPage())
                                    <span class="desa-page-link is-disabled" aria-disabled="true">Sebelumnya</span>
                                @else
                                    <a href="{{ $paginator->previousPageUrl() }}#daftar-berita" class="desa-page-link" rel="prev">Sebelumnya</a>
                                @endif
                            </li>
                            @foreach (range(1, $paginator->lastPage()) as $nomor)
                                <li>
                                    <a href="{{ $paginator->url($nomor) }}#daftar-berita" class="desa-page-link {{ $nomor === $paginator->currentPage() ? 'is-active' : '' }}" @if ($nomor === $paginator->currentPage()) aria-current="page" @endif>{{ $nomor }}</a>
                                </li>
                            @endforeach
                            <li>
                                @if ($paginator->hasMorePages())
                                    <a href="{{ $paginator->nextPageUrl() }}#daftar-berita" class="desa-page-link" rel="next">Berikutnya</a>
                                @else
                                    <span class="desa-page-link is-disabled" aria-disabled="true">Berikutnya</span>
                                @endif
                            </li>
                        </ul>
                    @endif
                </nav>
            @endif
        </div>
    </section>

    {{-- 3. PENGUMUMAN RESMI (Compact 2 Kolom Tanpa Kotak Berat) --}}
    <section id="pengumuman-resmi" class="home-section home-section--soft" aria-labelledby="pengumuman-title">
        <div class="container">
            <x-section-header
                eyebrow="Papan Informasi Warga"
                title="Pengumuman Resmi Pemerintah Desa"
                id="pengumuman-title"
                desc="Edaran pelayanan administrasi, jadwal kegiatan desa, dan informasi penting bagi warga." />

            <div class="pengumuman-list">
                @foreach ($pengumuman as $i => $edaran)
                    <article class="pengumuman-item reveal" style="transition-delay: {{ min($i, 5) * 50 }}ms">
                        <div class="d-flex align-items-center gap-2">
                            <span class="home-badge">Pengumuman</span>
                            <span class="home-meta-plain">{{ $edaran['kode'] }}</span>
                        </div>
                        <h3 class="h5 font-editorial text-navy mb-0">
                            <a href="{{ route('berita.show', ['slug' => $edaran['slug']]) }}" class="text-navy text-decoration-none">
                                {{ $edaran['judul'] }}
                            </a>
                        </h3>
                        <p class="text-muted-gov mb-1" style="max-width: 65ch;">{{ $edaran['ringkasan'] }}</p>
                        <a href="{{ route('berita.show', ['slug' => $edaran['slug']]) }}" class="home-text-link">
                            Detail Edaran
                        </a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 4. CTA RINGKAS KE GALERI --}}
    <section class="home-section" aria-labelledby="galeri-cta-title">
        <div class="container">
            <div class="galeri-cta-band reveal">
                <div>
                    <h2 id="galeri-cta-title" class="h4 font-editorial text-navy mb-1">
                        Galeri Dokumentasi Kegiatan Desa Sukomulyo
                    </h2>
                    <p class="text-muted-gov mb-0">
                        Telusuri dokumentasi foto kegiatan pemerintahan, gotong royong warga, dan pembangunan desa.
                    </p>
                </div>
                <a href="{{ route('galeri.index') }}" class="btn btn-gov-primary">
                    Buka Galeri Kegiatan
                </a>
            </div>
        </div>
    </section>

@endsection
