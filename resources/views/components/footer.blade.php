@php
    $routes = [
        'home' => \Illuminate\Support\Facades\Route::has('home') ? route('home') : url('/'),
        'profil' => \Illuminate\Support\Facades\Route::has('profil.index') ? route('profil.index') : url('/#profil-desa'),
        'esurat' => \Illuminate\Support\Facades\Route::has('esurat.index') ? route('esurat.index') : url('/#layanan-esurat'),
        'elapor' => \Illuminate\Support\Facades\Route::has('elapor.index') ? route('elapor.index') : url('/#layanan-elapor'),
        'elapor_tracking' => \Illuminate\Support\Facades\Route::has('elapor.tracking') ? route('elapor.tracking') : url('/#layanan-elapor'),
        'wisata' => \Illuminate\Support\Facades\Route::has('wisata.index') ? route('wisata.index') : url('/#potensi-desa'),
        'umkm' => \Illuminate\Support\Facades\Route::has('umkm.index') ? route('umkm.index') : url('/#potensi-desa'),
        'berita' => \Illuminate\Support\Facades\Route::has('berita.index') ? route('berita.index') : url('/#berita-terbaru'),
    ];
@endphp

<footer class="site-footer mt-auto">
    <div class="container py-5">
        <div class="row g-4 g-lg-5 align-items-start">
            {{-- Kolom Kiri (Asimetris): Identitas Institusional --}}
            <div class="col-lg-5">
                <p class="footer-heading mb-2">Pemerintahan Desa</p>
                <h2 class="footer-brand-title mb-3">Pemerintah Desa Sukomulyo</h2>
                <p class="footer-desc mb-4">
                    Portal Web Terpadu resmi Pemerintah Desa Sukomulyo sebagai sarana keterbukaan informasi publik, pelayanan administrasi digital, dan aspirasi masyarakat.
                </p>
                <div class="footer-address">
                    Desa Sukomulyo, Kecamatan Sepaku<br>
                    Kabupaten Penajam Paser Utara<br>
                    Provinsi Kalimantan Timur, Indonesia
                </div>
            </div>

            {{-- Kolom Kanan: Indeks Navigasi, Layanan & Kontak --}}
            <div class="col-lg-7">
                <div class="footer-columns-wrap">
                    <div class="row g-4">
                        <div class="col-6 col-sm-4">
                            <h3 class="footer-heading">Informasi</h3>
                            <ul class="list-unstyled footer-links mb-0">
                                <li><a href="{{ $routes['home'] }}">Beranda</a></li>
                                <li><a href="{{ $routes['profil'] }}">Profil Desa</a></li>
                                <li><a href="{{ $routes['berita'] }}">Berita &amp; Kegiatan</a></li>
                                <li><a href="{{ $routes['wisata'] }}">Potensi Wisata</a></li>
                            </ul>
                        </div>

                        <div class="col-6 col-sm-4">
                            <h3 class="footer-heading">Layanan Publik</h3>
                            <ul class="list-unstyled footer-links mb-0">
                                <li><a href="{{ $routes['esurat'] }}">Layanan E-Surat</a></li>
                                <li><a href="{{ $routes['elapor'] }}">Pengaduan E-Lapor</a></li>
                                <li><a href="{{ $routes['elapor_tracking'] }}">Lacak Laporan</a></li>
                                <li><a href="{{ $routes['umkm'] }}">Katalog UMKM</a></li>
                            </ul>
                        </div>

                        <div class="col-12 col-sm-4">
                            <h3 class="footer-heading">Kontak Kantor</h3>
                            <ul class="list-unstyled footer-contact mb-0">
                                <li>
                                    <span class="footer-contact-label">Alamat Kantor</span>
                                    <span>Menunggu data alamat resmi</span>
                                </li>
                                <li>
                                    <span class="footer-contact-label">Telepon / Email</span>
                                    <span>Menunggu data kontak resmi</span>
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
                <p class="mb-0 small text-gold">
                    Kecamatan Sepaku &bull; Kabupaten Penajam Paser Utara
                </p>
            </div>
        </div>
    </div>
</footer>
