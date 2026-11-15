{{--
    Header halaman internal (adaptasi .page-hero & .crumbs dari Bistro Elegance).
    Props:
    - title: Judul halaman (wajib)
    - lead: Ringkasan singkat halaman (opsional)
    - breadcrumbs: Array [['label' => '...', 'url' => '...']] (opsional)
--}}
@props([
    'title',
    'lead' => null,
    'breadcrumbs' => [],
])

<section class="desa-page-hero kaltim-motif-bg" aria-labelledby="page-hero-title">
    <div class="container">
        @if (count($breadcrumbs))
            <nav class="desa-breadcrumbs" aria-label="Breadcrumb">
                <a href="{{ \Illuminate\Support\Facades\Route::has('home') ? route('home') : url('/') }}">Beranda</a>
                @foreach ($breadcrumbs as $crumb)
                    <span aria-hidden="true">/</span>
                    @if (!empty($crumb['url']))
                        <a href="{{ $crumb['url'] }}">{{ $crumb['label'] }}</a>
                    @else
                        <span aria-current="page">{{ $crumb['label'] }}</span>
                    @endif
                @endforeach
            </nav>
        @endif

        <h1 id="page-hero-title" class="desa-page-hero-title">{{ $title }}</h1>

        @if ($lead)
            <p class="desa-page-hero-lead">{{ $lead }}</p>
        @endif
    </div>
</section>
