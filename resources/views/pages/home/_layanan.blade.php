{{-- LAYANAN CEPAT — gaya papan pengumuman / daftar layanan instansi desa --}}
@php
    $layananCepat = [
        [
            'judul' => 'E-Surat',
            'deskripsi' => 'Ajukan surat keterangan dan surat pengantar secara daring.',
            'href' => $link('esurat.index', '#layanan-publik'),
            'cta' => 'Ajukan Surat',
        ],
        [
            'judul' => 'E-Lapor',
            'deskripsi' => 'Sampaikan laporan kondisi lingkungan dan aspirasi warga.',
            'href' => $link('elapor.index', '#layanan-publik'),
            'cta' => 'Buat Laporan',
        ],
        [
            'judul' => 'Lacak Tiket',
            'deskripsi' => 'Pantau perkembangan verifikasi laporan menggunakan nomor tiket.',
            'href' => $link('elapor.tracking', '#layanan-publik'),
            'cta' => 'Lacak Tiket',
        ],
        [
            'judul' => 'Pengumuman',
            'deskripsi' => 'Edaran dan informasi resmi Pemerintah Desa Sukomulyo.',
            'href' => \Illuminate\Support\Facades\Route::has('berita.index') ? route('berita.index', ['kategori' => 'pengumuman']) . '#daftar-berita' : '#berita-terbaru',
            'cta' => 'Lihat Pengumuman',
        ],
    ];
@endphp

<section id="layanan-publik" class="home-section home-section--soft" aria-labelledby="layanan-title">
    <div class="container">
        <x-section-header
            title="Layanan Cepat untuk Warga"
            id="layanan-title"
            desc="Pilih layanan administrasi atau informasi yang Anda butuhkan." />

        <div class="home-service-board reveal">
            @foreach ($layananCepat as $layanan)
                <div class="home-service-row">
                    <div class="home-service-row-info">
                        <h3 class="home-service-row-title">{{ $layanan['judul'] }}</h3>
                        <p class="home-service-row-desc">{{ $layanan['deskripsi'] }}</p>
                    </div>
                    <a href="{{ $layanan['href'] }}" class="btn btn-gov-outline">{{ $layanan['cta'] }}</a>
                </div>
            @endforeach
        </div>
    </div>
</section>
