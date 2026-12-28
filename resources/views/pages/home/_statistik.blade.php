{{-- STATISTIK DESA — band full-bleed navy, counter animate --}}
{{-- TODO: Isi nilai statistik kependudukan & wilayah dengan data resmi SIAK desa --}}
@php
    $iconStat = [
        'users' => 'M15 14s1 0 1-1-1-4-5-4-5 3-5 4 1 1 1 1zm-7.978-1L7 12.996c.001-.264.167-1.03.76-1.72C8.312 10.629 9.282 10 11 10c1.717 0 2.687.63 3.24 1.276.593.69.758 1.457.76 1.72l-.008.002-.014.002zM11 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4m3-2a3 3 0 1 1-6 0 3 3 0 0 1 6 0M6.936 9.28a6 6 0 0 0-1.23-.247A7 7 0 0 0 5 9c-4 0-5 3-5 4q0 1 1 1h4.216A2.24 2.24 0 0 1 5 13c0-1.01.377-2.042 1.09-2.904.243-.294.526-.569.846-.816M4.92 10A5.5 5.5 0 0 0 4 13H1c0-.26.164-1.03.76-1.724.545-.636 1.492-1.256 3.16-1.275ZM1.5 5.5a3 3 0 1 1 6 0 3 3 0 0 1-6 0m3-2a2 2 0 1 0 0 4 2 2 0 0 0 0-4',
        'family' => 'M8.707 1.5a1 1 0 0 0-1.414 0L.646 8.146a.5.5 0 0 0 .708.708L2 8.207V13.5A1.5 1.5 0 0 0 3.5 15h9a1.5 1.5 0 0 0 1.5-1.5V8.207l.646.647a.5.5 0 0 0 .708-.708L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293zM13 7.207V13.5a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5V7.207l5-5z',
        'map' => 'M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10m0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6',
        'building' => 'M14.763.075A.5.5 0 0 1 15 .5v15a.5.5 0 0 1-.5.5h-3a.5.5 0 0 1-.5-.5V14h-1v1.5a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5V10a.5.5 0 0 1 .342-.474L6 7.64V4.5a.5.5 0 0 1 .276-.447l8-4a.5.5 0 0 1 .487.022',
    ];
    $semuaKosong = collect($statistikDesa)->every(fn ($s) => $s['nilai'] === null);
@endphp

<section id="statistik-desa" class="home-stats" aria-labelledby="statistik-title">
    <div class="container">
        <x-section-header
            eyebrow="Data Desa"
            title="Desa Sukomulyo dalam Angka"
            id="statistik-title"
            :light="true" />

        <div class="row g-4">
            @foreach ($statistikDesa as $i => $stat)
                @php $angka = is_numeric($stat['nilai'] ?? null) ? (int) $stat['nilai'] : null; @endphp
                <div class="col-6 col-lg-3 reveal" style="transition-delay: {{ $i * 50 }}ms">
                    <div class="home-stat">
                        <svg class="home-stat-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true" focusable="false">
                            <path d="{{ $iconStat[$stat['icon']] ?? $iconStat['building'] }}"/>
                        </svg>
                        <div class="home-stat-value"
                             @if ($angka !== null) data-counter="{{ $angka }}" @endif>
                            {{ $angka !== null ? number_format($angka, 0, ',', '.') : '—' }}
                        </div>
                        <div class="home-stat-label">{{ $stat['label'] }}</div>
                    </div>
                </div>
            @endforeach
        </div>

        @if ($semuaKosong)
            <p class="home-stats-note">Data kependudukan menunggu verifikasi perangkat desa.</p>
        @endif
    </div>
</section>
