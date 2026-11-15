{{--
    Tautan editorial reusable.
    - Jika $href tersedia: tampil sebagai tautan aktif dengan panah.
    - Jika $href null (route belum dibuat): tampil sebagai teks status, bukan tautan mati.

    Contoh:
    <x-editorial-link :href="$url" label="Lihat Profil Desa" />
    <x-editorial-link :href="null" label="Katalog UMKM" pending="Tahap berikutnya" class="editorial-link-light" />
--}}
@props([
    'href' => null,
    'label',
    'pending' => 'Segera tersedia',
])

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => 'editorial-link']) }}>
        <span>{{ $label }}</span>
        <span class="editorial-link-arrow" aria-hidden="true">&rarr;</span>
    </a>
@else
    <span {{ $attributes->merge(['class' => 'editorial-link is-pending']) }}>
        <span>{{ $label }}</span>
        <span class="editorial-link-status">{{ $pending }}</span>
    </span>
@endif

