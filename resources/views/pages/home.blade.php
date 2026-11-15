@extends('layouts.app')

@section('title', 'Beranda')
@section('meta_description', 'Portal resmi Pemerintah Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, Kalimantan Timur. Informasi publik, layanan surat daring, dan pengaduan masyarakat.')

@php
    /*
     * Resolver tautan: mengembalikan URL route jika sudah terdaftar,
     * atau fallback (anchor di halaman ini / null) jika belum tersedia.
     */
    $link = fn (string $name, ?string $fallback = null) => \Illuminate\Support\Facades\Route::has($name) ? route($name) : $fallback;

    /*
     * Data konten (siap diisi dari Controller/CMS pada tahap backend).
     * Struktur item yang diharapkan:
     * ['judul', 'kategori', 'tanggal', 'ringkasan', 'url', 'gambar']
     */
    $beritaUtama = $beritaUtama ?? null;
    $beritaLainnya = $beritaLainnya ?? [];
    $pengumuman = $pengumuman ?? [];

    $jenisSurat = [
        'Surat Keterangan Usaha (SKU)',
        'Surat Keterangan Tidak Mampu (SKTM)',
        'Surat Keterangan Domisili',
        'Surat Pengantar SKCK',
        'Surat Pengantar Umum',
    ];

    $potensi = [
        [
            'judul' => 'Destinasi Wisata',
            'deskripsi' => 'Informasi tempat wisata desa, galeri dokumentasi, fasilitas, dan petunjuk lokasi.',
            'route' => 'wisata.index',
        ],
        [
            'judul' => 'Katalog UMKM',
            'deskripsi' => 'Etalase produk usaha mikro, kecil, dan menengah warga lengkap dengan akses pemesanan.',
            'route' => 'umkm.index',
        ],
        [
            'judul' => 'Karya & Inovasi Warga',
            'deskripsi' => 'Ruang dokumentasi kerajinan lokal, kegiatan kebudayaan, dan inovasi masyarakat.',
            'route' => 'karya.index',
        ],
    ];
@endphp

@section('content')

    {{-- ================================================================
         A. HERO / IDENTITAS PORTAL
         ================================================================ --}}
    <section class="home-hero" aria-labelledby="hero-title">
        <div class="container">
            <div class="row g-4 g-lg-5 align-items-center">
                <div class="col-lg-7">
                    <span class="editorial-eyebrow">Portal Resmi Pemerintah Desa</span>
                    <h1 id="hero-title" class="home-hero-title">
                        Pemerintah Desa Sukomulyo,
                        <em>melayani lebih dekat</em> melalui satu portal terpadu.
                    </h1>
                    <p class="home-hero-lead mb-4">
                        Sarana resmi untuk memperoleh informasi pemerintahan desa, mengajukan surat keterangan administrasi secara daring, dan menyampaikan aspirasi maupun pengaduan masyarakat.
                    </p>
                    <div class="d-flex flex-wrap gap-2 gap-sm-3 mb-4 mb-lg-5">
                        <a href="{{ $link('profil.index', '#profil-desa') }}" class="btn btn-gov-primary">Profil Desa</a>
                        <a href="#pelayanan" class="btn btn-gov-outline">Pelayanan Masyarakat</a>
                    </div>
                    <p class="home-hero-meta hairline-top pt-3 mb-0">
                        <span>Kecamatan Sepaku</span><span>Kabupaten Penajam Paser Utara</span><span>Kalimantan Timur</span>
                    </p>
                </div>

                <div class="col-lg-5">
                    <figure class="editorial-photo-frame home-hero-photo mb-0">
                        {{-- Ganti blok placeholder ini dengan <img> dokumentasi resmi desa --}}
                        <div class="editorial-photo-placeholder" role="img" aria-label="Area foto dokumentasi Desa Sukomulyo">
                            <p class="fw-semibold mb-1 text-navy">Foto Dokumentasi Desa</p>
                            <p class="small text-muted-gov mb-0">Menunggu foto resmi Kantor Desa atau kegiatan masyarakat Desa Sukomulyo.</p>
                        </div>
                        <figcaption class="editorial-photo-caption">
                            Dokumentasi Pemerintah Desa Sukomulyo.
                        </figcaption>
                    </figure>
                </div>
            </div>
        </div>
    </section>

    {{-- Indeks Akses Cepat --}}
    <nav class="container" aria-label="Akses cepat layanan dan informasi">
        <div class="row g-0 home-index">
            <div class="col-6 col-lg-3">
                <a href="{{ $link('esurat.index', '#layanan-esurat') }}" class="home-index-item">
                    <span class="home-index-num">01</span>
                    <span class="home-index-label">Layanan Surat <span aria-hidden="true">&rarr;</span></span>
                    <span class="home-index-desc">Pengajuan surat administrasi desa</span>
                </a>
            </div>
            <div class="col-6 col-lg-3">
                <a href="{{ $link('elapor.index', '#layanan-elapor') }}" class="home-index-item">
                    <span class="home-index-num">02</span>
                    <span class="home-index-label">Pengaduan <span aria-hidden="true">&rarr;</span></span>
                    <span class="home-index-desc">Aspirasi, laporan, dan saran warga</span>
                </a>
            </div>
            <div class="col-6 col-lg-3">
                <a href="{{ $link('berita.index', '#berita-terbaru') }}" class="home-index-item">
                    <span class="home-index-num">03</span>
                    <span class="home-index-label">Berita &amp; Pengumuman <span aria-hidden="true">&rarr;</span></span>
                    <span class="home-index-desc">Informasi resmi pemerintah desa</span>
                </a>
            </div>
            <div class="col-6 col-lg-3">
                <a href="#potensi-desa" class="home-index-item">
                    <span class="home-index-num">04</span>
                    <span class="home-index-label">Potensi Desa <span aria-hidden="true">&rarr;</span></span>
                    <span class="home-index-desc">Wisata, UMKM, dan karya warga</span>
                </a>
            </div>
        </div>
    </nav>

    {{-- ================================================================
         B. PROFIL SINGKAT DESA
         ================================================================ --}}
    <section id="profil-desa" class="section-padding bg-surface home-profile" aria-labelledby="profil-title">
        <div class="container">
            <div class="row g-4 g-lg-5">
                <div class="col-lg-5">
                    <span class="editorial-eyebrow">Profil Desa</span>
                    <h2 id="profil-title" class="editorial-title mb-4">Mengenal Desa Sukomulyo</h2>
                    <p class="home-profile-statement mb-0">
                        Desa Sukomulyo merupakan salah satu desa di Kecamatan Sepaku, Kabupaten Penajam Paser Utara, Provinsi Kalimantan Timur.
                    </p>
                </div>

                <div class="col-lg-6 offset-lg-1">
                    <p class="editorial-lead mb-4">
                        Halaman profil menyajikan gambaran resmi mengenai desa dan penyelenggaraan pemerintahannya. Seluruh data profil akan dipublikasikan setelah melalui verifikasi Pemerintah Desa Sukomulyo.
                    </p>

                    <dl class="home-profile-topics mb-4">
                        <div class="home-profile-topic">
                            <dt class="home-profile-topic-title">Sejarah Desa</dt>
                            <dd class="home-profile-topic-status">Menunggu data resmi</dd>
                        </div>
                        <div class="home-profile-topic">
                            <dt class="home-profile-topic-title">Visi dan Misi</dt>
                            <dd class="home-profile-topic-status">Menunggu data resmi</dd>
                        </div>
                        <div class="home-profile-topic">
                            <dt class="home-profile-topic-title">Struktur Pemerintahan Desa</dt>
                            <dd class="home-profile-topic-status">Menunggu data resmi</dd>
                        </div>
                        <div class="home-profile-topic">
                            <dt class="home-profile-topic-title">Data Wilayah &amp; Kependudukan</dt>
                            <dd class="home-profile-topic-status">Menunggu data resmi</dd>
                        </div>
                    </dl>

                    <x-editorial-link :href="$link('profil.index')" label="Profil Desa Lengkap" pending="Halaman sedang disiapkan" />
                </div>
            </div>
        </div>
    </section>

    {{-- ================================================================
         C. PELAYANAN PUBLIK
         ================================================================ --}}
    <section id="pelayanan" class="section-padding home-services" aria-labelledby="pelayanan-title">
        <div class="container">
            <div class="row g-4 align-items-end mb-4 mb-lg-5">
                <div class="col-lg-6">
                    <span class="editorial-eyebrow">Pelayanan Publik</span>
                    <h2 id="pelayanan-title" class="editorial-title mb-0">Layanan desa yang dapat diakses dari mana saja</h2>
                </div>
                <div class="col-lg-5 offset-lg-1">
                    <p class="editorial-lead mb-0">
                        Dua layanan prioritas disiapkan untuk mempermudah masyarakat berurusan dengan pemerintah desa tanpa harus selalu datang ke kantor.
                    </p>
                </div>
            </div>

            <div class="row g-0 hairline-top">
                {{-- E-Surat --}}
                <article id="layanan-esurat" class="col-lg-6 home-service pe-lg-5">
                    <p class="home-service-kicker">Layanan 01 &mdash; Administrasi</p>
                    <h3 class="home-service-title">E-Surat</h3>
                    <p class="home-service-desc">
                        Pengajuan surat keterangan administrasi desa secara daring, mulai dari pengisian data pemohon hingga pemantauan status pengajuan.
                    </p>

                    <p class="home-service-list-label">Jenis surat yang direncanakan</p>
                    <ul class="home-service-list">
                        @foreach ($jenisSurat as $surat)
                            <li>{{ $surat }}</li>
                        @endforeach
                        <li class="text-muted-gov">Serta jenis surat keterangan lainnya</li>
                    </ul>

                    <p class="home-service-note">
                        Pengajuan mendukung pengunggahan dokumen persyaratan berupa KTP dan Kartu Keluarga (KK).
                    </p>

                    <x-editorial-link :href="$link('esurat.index')" label="Buka Layanan Surat" pending="Segera tersedia" />
                </article>

                {{-- E-Lapor --}}
                <article id="layanan-elapor" class="col-lg-6 home-service home-service-divider">
                    <p class="home-service-kicker">Layanan 02 &mdash; Aspirasi</p>
                    <h3 class="home-service-title">E-Lapor</h3>
                    <p class="home-service-desc">
                        Sarana resmi bagi masyarakat untuk menyampaikan aspirasi, laporan, keluhan, maupun saran kepada Pemerintah Desa Sukomulyo.
                    </p>

                    <p class="home-service-list-label">Alur penyampaian laporan</p>
                    <ol class="home-service-steps">
                        <li>
                            <strong>Sampaikan laporan</strong>
                            <span>Pilih kategori, tuliskan lokasi dan kronologi kejadian.</span>
                        </li>
                        <li>
                            <strong>Terima nomor tiket</strong>
                            <span>Setiap laporan memperoleh nomor tiket sebagai bukti.</span>
                        </li>
                        <li>
                            <strong>Pantau tindak lanjut</strong>
                            <span>Status penanganan dapat dilacak menggunakan nomor tiket.</span>
                        </li>
                    </ol>

                    <x-editorial-link :href="$link('elapor.index')" label="Buka Layanan Pengaduan" pending="Segera tersedia" />
                </article>
            </div>
        </div>
    </section>

    {{-- ================================================================
         D. BERITA DAN PENGUMUMAN
         ================================================================ --}}
    <section id="berita-terbaru" class="section-padding hairline-top home-news" aria-labelledby="berita-title">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4 mb-lg-5">
                <div>
                    <span class="editorial-eyebrow">Kabar Desa</span>
                    <h2 id="berita-title" class="editorial-title mb-0">Berita dan Pengumuman</h2>
                </div>
                <x-editorial-link :href="$link('berita.index')" label="Indeks Berita" pending="Segera tersedia" />
            </div>

            <div class="row g-4 g-lg-5">
                {{-- Berita Utama --}}
                <div class="col-lg-7">
                    @if ($beritaUtama)
                        <article class="home-news-feature">
                            <a href="{{ data_get($beritaUtama, 'url') }}" class="d-block mb-3">
                                <img src="{{ data_get($beritaUtama, 'gambar') }}" alt="{{ data_get($beritaUtama, 'judul') }}" class="img-fluid w-100 home-news-image">
                            </a>
                            <p class="home-news-meta">
                                {{ data_get($beritaUtama, 'kategori') }} &middot; {{ data_get($beritaUtama, 'tanggal') }}
                            </p>
                            <h3 class="home-news-title">
                                <a href="{{ data_get($beritaUtama, 'url') }}">{{ data_get($beritaUtama, 'judul') }}</a>
                            </h3>
                            <p class="text-muted-gov mb-0">{{ data_get($beritaUtama, 'ringkasan') }}</p>
                        </article>
                    @else
                        <article class="home-news-feature">
                            <div class="editorial-photo-frame mb-3">
                                <div class="editorial-photo-placeholder home-news-placeholder" role="img" aria-label="Area foto berita utama">
                                    <p class="fw-semibold mb-1 text-navy">Foto Berita Utama</p>
                                    <p class="small text-muted-gov mb-0">Ditampilkan bersama berita resmi yang diterbitkan.</p>
                                </div>
                            </div>
                            <p class="home-news-meta">Berita Utama</p>
                            <h3 class="home-news-title">Belum ada berita yang diterbitkan</h3>
                            <p class="text-muted-gov mb-0">
                                Berita kegiatan dan informasi pembangunan desa akan diperbarui secara berkala oleh Pemerintah Desa Sukomulyo.
                            </p>
                        </article>
                    @endif
                </div>

                {{-- Kolom Pendamping --}}
                <aside class="col-lg-5">
                    <div class="home-news-aside mb-4">
                        <h3 class="home-news-aside-heading">Berita Lainnya</h3>
                        @forelse ($beritaLainnya as $item)
                            <article class="home-news-list-item">
                                <p class="home-news-meta mb-1">{{ data_get($item, 'tanggal') }}</p>
                                <a href="{{ data_get($item, 'url') }}">{{ data_get($item, 'judul') }}</a>
                            </article>
                        @empty
                            <p class="home-news-empty">Informasi akan diperbarui oleh pemerintah desa.</p>
                        @endforelse
                    </div>

                    <div class="home-news-aside">
                        <h3 class="home-news-aside-heading">Pengumuman Resmi</h3>
                        @forelse ($pengumuman as $item)
                            <article class="home-news-list-item">
                                <p class="home-news-meta mb-1">{{ data_get($item, 'tanggal') }}</p>
                                <a href="{{ data_get($item, 'url') }}">{{ data_get($item, 'judul') }}</a>
                            </article>
                        @empty
                            <p class="home-news-empty">Belum ada pengumuman resmi. Pengumuman akan diterbitkan oleh Pemerintah Desa Sukomulyo melalui kanal ini.</p>
                        @endforelse
                    </div>
                </aside>
            </div>
        </div>
    </section>

    {{-- ================================================================
         E. POTENSI DESA (Pengenalan Fase 2)
         ================================================================ --}}
    <section id="potensi-desa" class="section-padding home-potential" aria-labelledby="potensi-title">
        <div class="container">
            <div class="row g-4 g-lg-5">
                <div class="col-lg-4">
                    <span class="editorial-eyebrow">Potensi Desa</span>
                    <h2 id="potensi-title" class="editorial-title mb-3">Ruang bagi potensi dan karya masyarakat</h2>
                    <p class="home-potential-intro mb-0">
                        Portal ini juga disiapkan sebagai sarana promosi kekayaan lokal Desa Sukomulyo. Modul-modul berikut akan dikembangkan pada tahap selanjutnya.
                    </p>
                </div>

                <div class="col-lg-7 offset-lg-1">
                    @foreach ($potensi as $i => $item)
                        <div class="home-potential-item">
                            <span class="home-potential-num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <div>
                                <h3 class="home-potential-title">{{ $item['judul'] }}</h3>
                                <p class="home-potential-desc mb-3">{{ $item['deskripsi'] }}</p>
                                <x-editorial-link :href="$link($item['route'])" :label="'Jelajahi ' . $item['judul']" pending="Tahap pengembangan berikutnya" class="editorial-link-light" />
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- ================================================================
         F. PENUTUP / INFORMASI PELAYANAN
         ================================================================ --}}
    <section class="section-padding home-closing" aria-labelledby="penutup-title">
        <div class="container">
            <div class="row g-4 g-lg-5 align-items-center">
                <div class="col-lg-7">
                    <div class="home-closing-statement">
                        <h2 id="penutup-title" class="home-closing-title mb-3">
                            Memerlukan layanan administrasi atau ingin menyampaikan aspirasi?
                        </h2>
                        <p class="editorial-lead mb-4">
                            Gunakan layanan daring resmi Pemerintah Desa Sukomulyo. Pastikan informasi yang Anda peroleh berasal dari kanal resmi pemerintah desa.
                        </p>
                        <div class="d-flex flex-wrap gap-2 gap-sm-3">
                            <a href="{{ $link('esurat.index', '#layanan-esurat') }}" class="btn btn-gov-primary">Layanan Surat</a>
                            <a href="{{ $link('elapor.index', '#layanan-elapor') }}" class="btn btn-gov-outline">Sampaikan Pengaduan</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 offset-lg-1">
                    <div class="home-office">
                        <h3 class="h6 mb-3">Kantor Pemerintah Desa Sukomulyo</h3>
                        <dl class="mb-0">
                            <dt>Alamat</dt>
                            <dd>Menunggu data alamat resmi</dd>
                            <dt>Jam Pelayanan</dt>
                            <dd>Menunggu jadwal pelayanan resmi</dd>
                            <dt>Kontak</dt>
                            <dd class="mb-0">Menunggu data kontak resmi</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
