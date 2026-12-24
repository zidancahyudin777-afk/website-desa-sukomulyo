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

    $footerLogo = file_exists(public_path('images/logo/logo-desa.png'))
        ? asset('images/logo/logo-desa.png')
        : (file_exists(public_path('images/logo/logo-ppu.png'))
            ? asset('images/logo/logo-ppu.png')
            : asset('images/logo/logo-ppu.svg'));
@endphp

<footer class="site-footer mt-auto">
    <div class="container py-5">
        <div class="row g-4 g-lg-5 align-items-start">
            {{-- Kolom Kiri: Identitas Pemerintah Desa --}}
            <div class="col-lg-5">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <img src="{{ $footerLogo }}" alt="Lambang Kabupaten Penajam Paser Utara" width="43" height="50" class="gov-crest-img" loading="lazy">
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
                                <li><a href="{{ \Illuminate\Support\Facades\Route::has('privasi.index') ? route('privasi.index') : url('/kebijakan-privasi') }}">Kebijakan Privasi</a></li>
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
