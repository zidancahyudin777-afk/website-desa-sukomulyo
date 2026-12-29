{{-- LAYANAN CEPAT — gaya papan pengumuman / daftar layanan instansi desa + syarat surat dari config/surat.php --}}
@php
    $layananCepat = [
        [
            'judul' => 'E-Surat',
            'deskripsi' => 'Ajukan surat keterangan dan surat pengantar secara daring.',
            'href' => $link('esurat.index', '#layanan-publik'),
            'cta' => 'Ajukan Surat',
            'icon' => 'M4 0h5.293A1 1 0 0 1 10 .293L13.707 4a1 1 0 0 1 .293.707V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2m5.5 1.5v2a1 1 0 0 0 1 1h2zM4.5 8a.5.5 0 0 0 0 1h7a.5.5 0 0 0 0-1zm0 2.5a.5.5 0 0 0 0 1h7a.5.5 0 0 0 0-1zm0 2.5a.5.5 0 0 0 0 1h4a.5.5 0 0 0 0-1z',
        ],
        [
            'judul' => 'E-Lapor',
            'deskripsi' => 'Sampaikan laporan kondisi lingkungan dan aspirasi warga.',
            'href' => $link('elapor.index', '#layanan-publik'),
            'cta' => 'Buat Laporan',
            'icon' => 'M2 1a1 1 0 0 0-1 1v8a1 1 0 0 0 1 1h9.586a2 2 0 0 1 1.414.586l2 2V2a1 1 0 0 0-1-1zm12-1a2 2 0 0 1 2 2v12.793a.5.5 0 0 1-.854.353l-2.853-2.853a1 1 0 0 0-.707-.293H2a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2z',
        ],
        [
            'judul' => 'Lacak Tiket',
            'deskripsi' => 'Pantau perkembangan verifikasi laporan menggunakan nomor tiket.',
            'href' => $link('elapor.tracking', '#layanan-publik'),
            'cta' => 'Lacak Tiket',
            'icon' => 'M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0',
        ],
        [
            'judul' => 'Pengumuman',
            'deskripsi' => 'Edaran dan informasi resmi Pemerintah Desa Sukomulyo.',
            'href' => \Illuminate\Support\Facades\Route::has('berita.index') ? route('berita.index', ['kategori' => 'pengumuman']) . '#daftar-berita' : '#berita-terbaru',
            'cta' => 'Lihat Pengumuman',
            'icon' => 'M13 2.5a1.5 1.5 0 0 1 3 0v11a1.5 1.5 0 0 1-3 0zm-1 .724c-2.067.95-4.539 1.481-7 1.656v6.237a25 25 0 0 1 1.088.085c2.053.204 4.038.668 5.912 1.56zm-8 7.841V4.934c-.68.027-1.399.043-2.008.053A2.02 2.02 0 0 0 0 7v2c0 1.106.896 1.996 1.994 2.009l.496.008a64 64 0 0 1 1.51.048',
        ],
    ];

    $daftarJenisSurat = collect(config('surat.jenis', []));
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
                    <span class="home-service-row-icon" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                            <path d="{{ $layanan['icon'] }}"/>
                        </svg>
                    </span>
                    <div class="home-service-row-info">
                        <h3 class="home-service-row-title">{{ $layanan['judul'] }}</h3>
                        <p class="home-service-row-desc">{{ $layanan['deskripsi'] }}</p>
                    </div>
                    <a href="{{ $layanan['href'] }}" class="btn btn-gov-outline">{{ $layanan['cta'] }}</a>
                </div>
            @endforeach
        </div>

        @if ($daftarJenisSurat->isNotEmpty())
            <div class="home-syarat-panel mt-4 reveal">
                <div class="home-syarat-panel-head">
                    <h3 class="home-syarat-panel-title">Jenis Surat &amp; Syarat Berkas Utama</h3>
                    <a href="{{ $link('esurat.index', '#layanan-publik') }}#daftar-persyaratan" class="home-text-link">Lihat rincian persyaratan</a>
                </div>
                <div class="home-syarat-list">
                    @foreach ($daftarJenisSurat as $itemSurat)
                        @php
                            $syaratRingkas = collect($itemSurat['syarat_berkas'] ?? [])
                                ->pluck('label')
                                ->filter()
                                ->implode(', ');
                        @endphp
                        <div class="home-syarat-row">
                            <span class="home-syarat-name">{{ $itemSurat['nama'] }}</span>
                            @if ($syaratRingkas !== '')
                                <span class="home-syarat-docs">Syarat: {{ $syaratRingkas }}</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
