{{-- BERITA TERBARU — pola editorial: 1 featured (7/12) + 3 kecil (5/12), tanpa kotak placeholder bila foto kosong --}}
<section id="berita-terbaru" class="home-section home-section--white" aria-labelledby="berita-title">
    <div class="container">
        <x-section-header
            title="Kabar Terbaru dari Desa"
            id="berita-title"
            :href="$link('berita.index')"
            linkLabel="Lihat semua berita" />

        @if ($beritaUtama)
            @php
                $utamaHasFoto = ! str_starts_with((string) $beritaUtama->gambar, 'data:image/svg+xml');
            @endphp
            <div class="row g-4 g-lg-5">
                <div class="col-lg-7 reveal">
                    <article class="home-feature {{ $utamaHasFoto ? '' : 'is-text-only' }}">
                        @if ($utamaHasFoto)
                            <a href="{{ $beritaUtama->url }}" class="home-feature-media" tabindex="-1" aria-hidden="true">
                                <img src="{{ $beritaUtama->gambar }}" alt="" loading="eager">
                            </a>
                        @endif
                        <div class="home-meta">
                            <span class="home-badge">{{ $beritaUtama->kategori }}</span>
                            <span>{{ $beritaUtama->tanggal }}</span>
                        </div>
                        <h3 class="home-feature-title">
                            <a href="{{ $beritaUtama->url }}">{{ $beritaUtama->judul }}</a>
                        </h3>
                        @if (! $utamaHasFoto && ! empty($beritaUtama->ringkasan))
                            <p class="home-feature-excerpt">{{ $beritaUtama->ringkasan }}</p>
                        @endif
                        <a href="{{ $beritaUtama->url }}" class="home-text-link">Baca selengkapnya</a>
                    </article>
                </div>

                <div class="col-lg-5">
                    <ul class="home-news-list list-unstyled mb-0">
                        @foreach ($beritaLainnya->take(3) as $i => $item)
                            @php
                                $itemHasFoto = ! str_starts_with((string) $item->gambar, 'data:image/svg+xml');
                            @endphp
                            <li class="reveal" style="transition-delay: {{ ($i + 1) * 50 }}ms">
                                <article class="home-news-item {{ $itemHasFoto ? '' : 'is-text-only' }}">
                                    @if ($itemHasFoto)
                                        <div class="home-news-thumb">
                                            <img src="{{ $item->gambar }}" alt="" loading="lazy">
                                        </div>
                                    @endif
                                    <div class="home-news-body">
                                        @if (! $itemHasFoto)
                                            <span class="home-news-kicker">{{ $item->kategori }}</span>
                                        @endif
                                        <h3 class="home-news-title">
                                            <a href="{{ $item->url }}" class="stretched-link">{{ $item->judul }}</a>
                                        </h3>
                                        <span class="home-meta-plain">{{ $item->tanggal }}</span>
                                    </div>
                                </article>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @else
            <p class="home-empty">Belum ada berita yang diterbitkan.</p>
        @endif
    </div>
</section>
