{{--
    Kartu informasi resmi (adaptasi .info-card / .value dari Bistro Elegance).
    Props:
    - kicker: Label kategori kecil di atas judul (opsional)
    - title: Judul kartu (wajib)
    - text: Isi singkat atau gunakan slot default
--}}
@props([
    'kicker' => null,
    'title',
    'text' => null,
])

<article {{ $attributes->merge(['class' => 'desa-info-card']) }}>
    @if ($kicker)
        <p class="desa-info-card-kicker">{{ $kicker }}</p>
    @endif
    <h3 class="desa-info-card-title">{{ $title }}</h3>
    @if ($text)
        <p class="desa-info-card-text">{{ $text }}</p>
    @else
        <div class="desa-info-card-text">{{ $slot }}</div>
    @endif
</article>
