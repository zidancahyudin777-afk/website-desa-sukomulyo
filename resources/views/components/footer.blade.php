@php
    $routes = [
        'home' => \Illuminate\Support\Facades\Route::has('home') ? route('home') : url('/'),
        'profil' => \Illuminate\Support\Facades\Route::has('profil.index') ? route('profil.index') : url('/#profil-desa'),
        'statistik' => url('/#statistik-desa'),
        'esurat' => \Illuminate\Support\Facades\Route::has('esurat.index') ? route('esurat.index') : url('/#layanan-esurat'),
        'elapor' => \Illuminate\Support\Facades\Route::has('elapor.index') ? route('elapor.index') : url('/#layanan-elapor'),
        'elapor_tracking' => \Illuminate\Support\Facades\Route::has('elapor.tracking') ? route('elapor.tracking') : url('/#layanan-elapor'),
        'wisata' => \Illuminate\Support\Facades\Route::has('wisata.index') ? route('wisata.index') : url('/#potensi-desa'),
        'umkm' => \Illuminate\Support\Facades\Route::has('umkm.index') ? route('umkm.index') : url('/#potensi-desa'),
        'karya' => \Illuminate\Support\Facades\Route::has('karya.index') ? route('karya.index') : url('/#potensi-desa'),
        'berita' => \Illuminate\Support\Facades\Route::has('berita.index') ? route('berita.index') : url('/#berita-terbaru'),
        'galeri' => \Illuminate\Support\Facades\Route::has('galeri.index') ? route('galeri.index') : url('/#berita-terbaru'),
    ];
@endphp

<footer class="site-footer mt-auto">
    <div class="container py-5">
        <div class="row g-4 g-lg-5 align-items-start">
            {{-- Kolom Kiri: Identitas Pemerintah Desa --}}
            <div class="col-lg-5">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <span class="gov-crest" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="42" height="42" viewBox="0 0 48 48" fill="none">
                            <path d="M24 3L6 10V23C6 34.4 13.7 43.8 24 46C34.3 43.8 42 34.4 42 23V10L24 3Z" fill="#122B4A" stroke="#C6A45A" stroke-width="1.75"/>
                            <path d="M24 14L26.2 19.2L31.8 19.9L27.6 23.7L28.7 29.2L24 26.4L19.3 29.2L20.4 23.7L16.2 19.9L21.8 19.2L24 14Z" fill="#C6A45A"/>
                        </svg>
                    </span>
                    <div>
                        <p class="footer-heading mb-1">Kabupaten Penajam Paser Utara</p>
                        <h2 class="footer-brand-title mb-0">Pemerintah Desa Sukomulyo</h2>
                    </div>
                </div>
                <p class="footer-desc mb-3">
                    Website resmi Pemerintah Desa Sukomulyo sebagai sarana keterbukaan informasi publik, pelayanan administrasi masyarakat, dan komunikasi warga di wilayah Kecamatan Sepaku.
                </p>
                <div class="footer-address">
                    Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara, Provinsi Kalimantan Timur
                </div>
            </div>

            {{-- Kolom Kanan: Navigasi, Layanan & Kontak --}}
            <div class="col-lg-7">
                <div class="footer-columns-wrap">
                    <div class="row g-4">
                        <div class="col-6 col-sm-4">
                            <h3 class="footer-heading">Jelajahi</h3>
                            <ul class="list-unstyled footer-links mb-0">
                                <li><a href="{{ $routes['home'] }}">Beranda</a></li>
                                <li><a href="{{ $routes['profil'] }}">Profil Desa</a></li>
                                <li><a href="{{ $routes['statistik'] }}">Statistik Desa</a></li>
                                <li><a href="{{ $routes['berita'] }}">Berita &amp; Pengumuman</a></li>
                                <li><a href="{{ $routes['galeri'] }}">Galeri Kegiatan</a></li>
                                <li><a href="{{ $routes['wisata'] }}">Potensi Wisata</a></li>
                            </ul>
                        </div>

                        <div class="col-6 col-sm-4">
                            <h3 class="footer-heading">Layanan Publik</h3>
                            <ul class="list-unstyled footer-links mb-0">
                                <li><a href="{{ $routes['esurat'] }}">Pelayanan E-Surat</a></li>
                                <li><a href="{{ $routes['elapor'] }}">Pengaduan E-Lapor</a></li>
                                <li><a href="{{ $routes['elapor_tracking'] }}">Lacak Tiket Laporan</a></li>
                                <li><a href="{{ $routes['umkm'] }}">Katalog UMKM</a></li>
                                <li><a href="{{ $routes['karya'] }}">Karya &amp; Inovasi Warga</a></li>
                            </ul>
                        </div>

                        <div class="col-12 col-sm-4">
                            <h3 class="footer-heading">Kantor Desa</h3>
                            <ul class="list-unstyled footer-contact mb-0">
                                <li>
                                    <span class="footer-contact-label">Alamat Kantor</span>
                                    <span>Menunggu data resmi</span>
                                </li>
                                <li>
                                    <span class="footer-contact-label">Kontak Resmi</span>
                                    <span>Menunggu data resmi</span>
                                </li>
                                <li>
                                    <span class="footer-contact-label">Jam Pelayanan</span>
                                    <span>Menunggu jadwal resmi</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Bar Hak Cipta --}}
    <div class="footer-bottom">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 py-3 text-center text-md-start">
                <p class="mb-0 small">
                    &copy; {{ date('Y') }} Pemerintah Desa Sukomulyo. Seluruh hak cipta dilindungi.
                </p>
                <p class="mb-0 small">
                    Kecamatan Sepaku &bull; Kabupaten Penajam Paser Utara &bull; Kalimantan Timur
                </p>
            </div>
        </div>
    </div>
</footer>
