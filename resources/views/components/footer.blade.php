@php
    $routes = [
        'home' => route('home'),
        'profil' => route('profil.index'),
        'struktur' => route('struktur-organisasi'),
        'statistik' => route('statistik'),
        'esurat' => route('esurat.index'),
        'status_permohonan' => route('layanan.status-permohonan'),
        'elapor' => route('elapor.index'),
        'elapor_tracking' => route('elapor.tracking'),
        'wisata' => route('wisata.index'),
        'umkm' => route('umkm.index'),
        'karya' => route('karya.index'),
        'berita' => route('berita.index'),
        'galeri' => route('galeri.index'),
        'privasi' => route('privasi.index'),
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
                                <li><a href="{{ $routes['struktur'] }}">Struktur Organisasi</a></li>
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
                                <li><a href="{{ $routes['status_permohonan'] }}">Cek Status Permohonan</a></li>
                                <li><a href="{{ $routes['elapor'] }}">Pengaduan E-Lapor</a></li>
                                <li><a href="{{ $routes['elapor_tracking'] }}">Lacak Tiket Laporan</a></li>
                                <li><a href="{{ $routes['umkm'] }}">Katalog UMKM</a></li>
                                <li><a href="{{ $routes['karya'] }}">Karya &amp; Inovasi Warga</a></li>
                                <li><a href="{{ $routes['privasi'] }}">Kebijakan Privasi</a></li>
                            </ul>
                        </div>

                        <div class="col-12 col-sm-4">
                            {{-- TODO: Ganti placeholder alamat, kontak, dan jam pelayanan dengan data resmi kantor desa --}}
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
                <div class="d-flex flex-wrap justify-content-center align-items-center gap-3 small">
                    <span>Kecamatan Sepaku &bull; Kabupaten Penajam Paser Utara &bull; Kalimantan Timur</span>
                    <span aria-hidden="true">|</span>
                    @if (auth('warga')->check())
                        <a href="{{ route('warga.riwayat') }}" class="text-white-50 text-decoration-none">Riwayat Warga</a>
                    @else
                        <a href="{{ route('warga.login') }}" class="text-white-50 text-decoration-none">Masuk / Daftar Warga</a>
                    @endif
                    <span aria-hidden="true">&middot;</span>
                    <a href="{{ route('admin.login') }}" class="text-white-50 text-decoration-none">Login Admin</a>
                </div>
            </div>
        </div>
    </div>
</footer>
