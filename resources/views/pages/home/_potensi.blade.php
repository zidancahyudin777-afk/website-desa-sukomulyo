{{-- POTENSI DESA — horizontal strip (gambar 4/12 + teks 8/12), 1 item per kategori --}}
@php
    $potensiItems = [
        [
            'label' => 'Destinasi Wisata',
            'item' => $potensi['wisata'] ?? null,
            'fallbackTitle' => 'Destinasi Wisata Desa',
            'fallbackDesc' => 'Daya tarik wisata alam dan lingkungan di Desa Sukomulyo.',
            'href' => $link('wisata.index'),
            'linkLabel' => 'Lihat wisata',
        ],
        [
            'label' => 'Katalog UMKM',
            'item' => $potensi['umkm'] ?? null,
            'fallbackTitle' => 'Produk Usaha Warga',
            'fallbackDesc' => 'Produk olahan pangan, pertanian, dan usaha mikro warga.',
            'href' => $link('umkm.index'),
            'linkLabel' => 'Lihat UMKM',
        ],
        [
            'label' => 'Karya Warga',
            'item' => $potensi['karya'] ?? null,
            'fallbackTitle' => 'Karya dan Inovasi Warga',
            'fallbackDesc' => 'Kerajinan, seni budaya, dan gagasan inovatif masyarakat.',
            'href' => $link('karya.index'),
            'linkLabel' => 'Lihat karya',
        ],
    ];
@endphp

<section id="potensi-desa" class="home-section" aria-labelledby="potensi-title">
    <div class="container">
        <x-section-header
            eyebrow="Potensi"
            title="Potensi Wisata, UMKM, dan Karya Warga"
            id="potensi-title"
            desc="Kenali kekuatan lokal Desa Sukomulyo dari tiga sisi." />

        <div class="home-strip-list">
            @foreach ($potensiItems as $i => $row)
                @php
                    $judul = $row['item']?->judul ?? $row['fallbackTitle'];
                    $deskripsi = $row['item']
                        ? \Illuminate\Support\Str::limit(strip_tags((string) $row['item']->deskripsi), 120)
                        : $row['fallbackDesc'];
                    $gambar = $row['item']?->gambar;
                @endphp
                <article class="home-strip reveal" style="transition-delay: {{ $i * 50 }}ms">
                    <div class="row g-0 align-items-stretch">
                        <div class="col-md-4">
                            <a href="{{ $row['href'] }}" class="home-strip-media" tabindex="-1" aria-hidden="true">
                                @if ($gambar)
                                    <img src="{{ $gambar }}" alt="" loading="lazy">
                                @else
                                    <span class="home-strip-placeholder"></span>
                                @endif
                            </a>
                        </div>
                        <div class="col-md-8">
                            <div class="home-strip-body">
                                <span class="home-badge">{{ $row['label'] }}</span>
                                <h3 class="home-strip-title">{{ $judul }}</h3>
                                <p class="home-strip-desc">{{ $deskripsi }}</p>
                                <a href="{{ $row['href'] }}" class="home-text-link">
                                    <span>Lihat <span class="visually-hidden">{{ $judul }}</span></span>
                                    <span aria-hidden="true">&rarr;</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
