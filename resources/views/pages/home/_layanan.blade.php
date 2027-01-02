{{-- LAYANAN CEPAT — ikon grid 4 kolom desktop / 2 kolom mobile + syarat surat dari config/surat.php --}}
@php
    $layananCepat = [
        [
            'judul' => 'E-Surat',
            'deskripsi' => 'Ajukan surat keterangan secara daring.',
            'href' => $link('esurat.index', '#layanan-publik'),
            'path' => 'M5 4a.5.5 0 0 0 0 1h6a.5.5 0 0 0 0-1zm-.5 2.5A.5.5 0 0 1 5 6h6a.5.5 0 0 1 0 1H5a.5.5 0 0 1-.5-.5M5 8a.5.5 0 0 0 0 1h6a.5.5 0 0 0 0-1zm0 2a.5.5 0 0 0 0 1h3a.5.5 0 0 0 0-1zM2 2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2zm10-1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1',
        ],
        [
            'judul' => 'E-Lapor',
            'deskripsi' => 'Sampaikan laporan dan aspirasi warga.',
            'href' => $link('elapor.index', '#layanan-publik'),
            'path' => 'M14 1a1 1 0 0 1 1 1v8a1 1 0 0 1-1 1H4.414A2 2 0 0 0 3 11.586l-2 2V2a1 1 0 0 1 1-1zM2 0a2 2 0 0 0-2 2v12.793a.5.5 0 0 0 .854.353l2.853-2.853A1 1 0 0 1 4.414 12H14a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2z',
        ],
        [
            'judul' => 'Lacak Tiket',
            'deskripsi' => 'Pantau tindak lanjut laporan Anda.',
            'href' => $link('elapor.tracking', '#layanan-publik'),
            'path' => 'M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0',
        ],
        [
            'judul' => 'Pengumuman',
            'deskripsi' => 'Edaran resmi Pemerintah Desa.',
            'href' => \Illuminate\Support\Facades\Route::has('berita.index') ? route('berita.index', ['kategori' => 'pengumuman']) . '#daftar-berita' : '#berita-terbaru',
            'path' => 'M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2M8 1.918l-.797.161A4 4 0 0 0 4 6c0 .628-.134 2.197-.459 3.742-.16.767-.376 1.566-.663 2.258h10.244c-.287-.692-.502-1.49-.663-2.258C12.134 8.197 12 6.628 12 6a4 4 0 0 0-3.203-3.92zM14.22 12c.223.447.481.801.78 1H1c.299-.199.557-.553.78-1C2.68 10.2 3 6.88 3 6c0-2.42 1.72-4.44 4.005-4.901a1 1 0 1 1 1.99 0A5 5 0 0 1 13 6c0 .88.32 4.2 1.22 6',
        ],
    ];

    $daftarJenisSurat = collect(config('surat.jenis', []));
@endphp

<section id="layanan-publik" class="home-section home-section--soft" aria-labelledby="layanan-title">
    <div class="container">
        <x-section-header
            eyebrow="Layanan"
            title="Layanan Cepat untuk Warga"
            id="layanan-title"
            desc="Pilih layanan yang Anda butuhkan, prosesnya dapat dilakukan dari rumah." />

        <div class="row g-3 g-lg-4">
            @foreach ($layananCepat as $i => $layanan)
                <div class="col-6 col-lg-3 reveal" style="transition-delay: {{ $i * 50 }}ms">
                    <a href="{{ $layanan['href'] }}" class="home-service-tile">
                        <svg class="home-service-icon" xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true" focusable="false">
                            <path d="{{ $layanan['path'] }}"/>
                        </svg>
                        <h3 class="home-service-title">{{ $layanan['judul'] }}</h3>
                        <p class="home-service-desc">{{ $layanan['deskripsi'] }}</p>
                    </a>
                </div>
            @endforeach
        </div>

        @if ($daftarJenisSurat->isNotEmpty())
            @php
                $totalJenisSurat = $daftarJenisSurat->count();
                $kategoriMap = config('surat.kategori', [
                    'umum' => 'Umum',
                    'kependudukan' => 'Kependudukan',
                    'pernikahan' => 'Pernikahan',
                    'pertanahan' => 'Pertanahan',
                    'lainnya' => 'Lainnya',
                ]);
                $ringkasPerKategori = [];
                foreach ($kategoriMap as $kodeKategori => $labelKategori) {
                    $ringkasPerKategori[$kodeKategori] = [
                        'label' => $labelKategori,
                        'items' => [],
                    ];
                }
                foreach ($daftarJenisSurat as $itemSurat) {
                    $kat = (string) ($itemSurat['kategori'] ?? 'lainnya');
                    if (! array_key_exists($kat, $ringkasPerKategori)) {
                        $kat = 'lainnya';
                    }
                    $ringkasPerKategori[$kat]['items'][] = $itemSurat['nama'];
                }
            @endphp
            <div class="home-syarat-panel mt-4 reveal">
                <div class="home-syarat-panel-head">
                    <div>
                        <h3 class="home-syarat-panel-title">Jenis Surat &amp; Syarat Berkas Utama</h3>
                        <p class="small text-muted-gov mb-0 mt-1">{{ $totalJenisSurat }} jenis surat tersedia secara daring. Dikelompokkan dalam {{ count($ringkasPerKategori) }} kategori.</p>
                    </div>
                    <a href="{{ $link('esurat.index', '#layanan-publik') }}#daftar-persyaratan" class="home-text-link">
                        <span>Lihat semua jenis surat dan persyaratan</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>
                <div class="home-syarat-list">
                    @foreach ($ringkasPerKategori as $grup)
                        @php
                            $jumlah = count($grup['items']);
                            $contoh = implode(', ', array_slice($grup['items'], 0, 3));
                            if ($jumlah > 3) {
                                $contoh .= ', dan ' . ($jumlah - 3) . ' lainnya';
                            }
                        @endphp
                        <div class="home-syarat-row">
                            <span class="home-syarat-name">{{ $grup['label'] }} ({{ $jumlah }} jenis)</span>
                            <span class="home-syarat-docs">{{ $contoh }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
