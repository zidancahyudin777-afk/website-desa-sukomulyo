{{--
    Header section beranda: eyebrow + judul Lora + (opsional) deskripsi + (opsional) tautan kanan.
    Props: eyebrow, title, id, desc, href, linkLabel, light (untuk latar navy)
--}}
@props([
    'eyebrow',
    'title',
    'id' => null,
    'desc' => null,
    'href' => null,
    'linkLabel' => 'Selengkapnya',
    'light' => false,
])

<div class="home-section-header {{ $light ? 'is-light' : '' }}">
    <div class="home-section-header-text">
        <span class="home-eyebrow">{{ $eyebrow }}</span>
        <h2 @if ($id) id="{{ $id }}" @endif class="home-section-title">{{ $title }}</h2>
        @if ($desc)
            <p class="home-section-desc">{{ $desc }}</p>
        @endif
    </div>
    @if ($href)
        <a href="{{ $href }}" class="home-section-link">
            <span>{{ $linkLabel }}</span>
            <span aria-hidden="true">&rarr;</span>
        </a>
    @endif
</div>
