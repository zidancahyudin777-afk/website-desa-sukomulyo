@extends('layouts.app')

@section('title', $artikel['judul'])
@section('meta_description', $artikel['ringkasan'])
@section('og_type', 'article')
@section('og_image', $artikel['gambar'])

@section('content')

    <x-page-header
        :title="$artikel['judul']"
        :lead="$artikel['ringkasan']"
        :breadcrumbs="[
            ['label' => 'Berita & Informasi', 'url' => route('berita.index')],
            ['label' => $artikel['kategori']],
        ]"
    />

    <nav class="desa-subnav" aria-label="Navigasi halaman detail berita">
        <div class="container">
            <ul class="desa-subnav-list">
                <li><a href="{{ route('berita.index') }}" class="desa-subnav-link">&larr; Kembali ke Daftar Berita</a></li>
                <li><a href="#isi-berita" class="desa-subnav-link is-active">Isi Berita</a></li>
                <li><a href="#berita-terkait" class="desa-subnav-link">Berita Terkait</a></li>
            </ul>
        </div>
    </nav>

    {{-- KONTEN UTAMA ARTIKEL --}}
    <section id="isi-berita" class="home-section" aria-labelledby="artikel-heading">
        <div class="container">
            <div class="row g-4 g-lg-5 align-items-start">
                <div class="col-lg-8 reveal">
                    <article>
                        <div class="berita-article-media">
                            <img src="{{ $artikel['gambar'] }}" alt="{{ $artikel['judul'] }}">
                        </div>

                        <div class="d-flex flex-wrap align-items-center gap-2 pb-3 mb-4 hairline-bottom">
                            <span class="home-badge">{{ $artikel['kategori'] }}</span>
                            <span class="home-meta-plain">{{ $artikel['tanggal'] }}</span>
                        </div>

                        <h2 id="artikel-heading" class="h3 font-editorial text-navy mb-4">
                            {{ $artikel['judul'] }}
                        </h2>

                        <div class="berita-article-prose">
                            @foreach ($artikel['isi'] as $paragraf)
                                <p>{{ $paragraf }}</p>
                            @endforeach
                        </div>

                        @if (!empty($artikel['catatan_resmi']))
                            <div class="desa-article-callout" style="max-width: 65ch;">
                                <span class="desa-info-card-kicker d-block mb-1">Keterangan Informasi</span>
                                <p class="small text-muted-gov mb-0">{{ $artikel['catatan_resmi'] }}</p>
                            </div>
                        @endif

                        <div class="pt-4 mt-4 hairline-top">
                            <a href="{{ route('berita.index') }}" class="btn btn-gov-primary">
                                &larr; Kembali ke Daftar Berita
                            </a>
                        </div>
                    </article>
                </div>

                {{-- Sidebar Ringkas --}}
                <aside class="col-lg-4 reveal">
                    <div class="mb-4 pb-4 hairline-bottom">
                        <span class="home-eyebrow">Telusuri Kategori</span>
                        <h3 class="h5 font-editorial text-navy mb-3">Kategori Berita Desa</h3>
                        <div class="konten-filter-bar">
                            @foreach ($kategoriList as $kat)
                                <a
                                    href="{{ $kat['slug'] === 'all' ? route('berita.index') : route('berita.index', ['kategori' => $kat['slug']]) }}#daftar-berita"
                                    class="konten-filter-chip {{ $artikel['kategori_slug'] === $kat['slug'] ? 'is-active' : '' }}">
                                    {{ $kat['label'] }}
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <div class="home-office">
                        <span class="desa-info-card-kicker d-block">Dokumentasi Visual</span>
                        <h3 class="h5 text-navy mb-2">Galeri Kegiatan Desa</h3>
                        <p class="small text-muted-gov mb-3">
                            Lihat dokumentasi foto kegiatan pemerintahan, pembangunan, dan kemasyarakatan Desa Suko Mulyo.
                        </p>
                        <a href="{{ route('galeri.index') }}" class="btn btn-gov-outline w-100">
                            Buka Galeri Kegiatan &rarr;
                        </a>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    {{-- BERITA TERKAIT (List Horizontal, bukan 3 kolom) --}}
    @if (count($beritaTerkait))
        <section id="berita-terkait" class="home-section home-section--soft" aria-labelledby="terkait-title">
            <div class="container">
                <x-section-header
                    eyebrow="Bacaan Selanjutnya"
                    title="Berita & Informasi Terkait"
                    id="terkait-title"
                    :href="route('berita.index')"
                    linkLabel="Lihat Semua Berita" />

                <div class="berita-list">
                    @foreach ($beritaTerkait as $i => $item)
                        <article class="berita-list-item reveal" style="transition-delay: {{ min($i, 5) * 50 }}ms">
                            <a href="{{ route('berita.show', ['slug' => $item['slug']]) }}" class="berita-list-thumb" tabindex="-1" aria-hidden="true">
                                <img src="{{ $item['gambar'] }}" alt="" loading="lazy">
                            </a>
                            <div>
                                <div class="d-flex flex-wrap align-items-center gap-2">
                                    <span class="home-badge">{{ $item['kategori'] }}</span>
                                    <span class="home-meta-plain">{{ $item['tanggal'] }}</span>
                                </div>
                                <h3 class="berita-list-title">
                                    <a href="{{ route('berita.show', ['slug' => $item['slug']]) }}">
                                        {{ $item['judul'] }}
                                    </a>
                                </h3>
                                <a href="{{ route('berita.show', ['slug' => $item['slug']]) }}" class="home-text-link">
                                    <span>Baca selengkapnya</span>
                                    <span aria-hidden="true">&rarr;</span>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

@endsection
