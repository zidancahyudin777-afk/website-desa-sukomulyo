{{--
    Header section beranda: eyebrow + judul Lora + (opsional) deskripsi + (opsional) tautan kanan.
    Props: eyebrow, title, id, desc, href, linkLabel, light (untuk latar navy)
--}}
@props([
    'eyebrow' => null,
    'title',
    'id' => null,
    'desc' => null,
    'href' => null,
    'linkLabel' => 'Selengkapnya',
    'light' => false,
])

<div class="home-section-header {{ $light ? 'is-light' : '' }}">
    <div class="home-section-header-text">
        <h2 @if ($id) id="{{ $id }}" @endif class="home-section-title">{{ $title }}</h2>
        @if ($desc)
            <p class="home-section-desc">{{ $desc }}</p>
        @endif
    </div>
    @if ($href)
        <a href="{{ $href }}" class="home-section-link">{{ $linkLabel }}</a>
    @endif
</div>
