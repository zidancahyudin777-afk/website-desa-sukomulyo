@extends('layouts.app')

@section('title', 'Lacak Tiket E-Lapor')
@section('meta_description', 'Lacak status penanganan laporan atau aspirasi warga Desa Sukomulyo menggunakan nomor tiket E-Lapor.')
@section('meta_robots', 'noindex, nofollow')

@section('content')

    <x-page-header
        title="Lacak Status Tiket E-Lapor"
        lead="Masukkan nomor tiket pengaduan untuk memantau perkembangan verifikasi dan tindak lanjut dari Pemerintah Desa Sukomulyo."
        :breadcrumbs="[['label' => 'E-Lapor', 'url' => route('elapor.index')], ['label' => 'Lacak Tiket']]"
    />

    <nav class="desa-subnav" aria-label="Navigasi pelacakan E-Lapor">
        <div class="container py-2">
            <div class="konten-filter-bar">
                <a href="{{ route('elapor.index') }}" class="konten-filter-chip">&larr; Buat Laporan Baru</a>
                <a href="#pencarian-tiket" class="konten-filter-chip is-active">Lacak Tiket</a>
                @if (auth('warga')->check())
                    <a href="{{ route('warga.riwayat') }}" class="konten-filter-chip">Riwayat Saya &rarr;</a>
                @endif
            </div>
        </div>
    </nav>

    <section id="pencarian-tiket" class="home-section" aria-labelledby="lacak-title">
        <div class="container">
            <div class="tracking-wrap">
                <div class="layanan-form-panel mb-4 reveal">
                    <span class="home-eyebrow">Pencarian Tiket</span>
                    <h2 id="lacak-title" class="h4 font-editorial text-navy mb-3">Masukkan Nomor Tiket Laporan</h2>

                    <form action="{{ route('elapor.tracking') }}" method="GET" class="row g-3 align-items-end">
                        <div class="col-sm-8">
                            <label for="tiket" class="form-label fw-semibold small text-navy">Nomor Tiket Pengaduan</label>
                            <input type="text" id="tiket" name="tiket" value="{{ $kodeInput }}" class="form-control" placeholder="LPR-20261224-ABCD1234" required>
                        </div>
                        <div class="col-sm-4">
                            <button type="submit" class="btn btn-gov-primary w-100">Lacak Tiket</button>
                        </div>
                    </form>
                </div>

                @if ($hasil)
                    @php
                        $statusKode = $hasil['status_kode'] ?? 'diterima';
                        $statusBadge = match ($statusKode) {
                            'selesai' => 'badge-status--success',
                            'diproses' => 'badge-status--info',
                            'ditolak' => 'badge-status--danger',
                            default => 'badge-status--warning',
                        };
                        $tahapAktif = match ($statusKode) {
                            'selesai' => 3,
                            'diproses' => 2,
                            default => 1,
                        };
                        $timelineLapor = [
                            ['no' => 1, 'judul' => 'Laporan Diterima', 'ket' => 'Tiket tercatat di sistem'],
                            ['no' => 2, 'judul' => 'Sedang Diproses', 'ket' => 'Peninjauan & tindak lanjut petugas'],
                            ['no' => 3, 'judul' => 'Selesai', 'ket' => 'Penanganan laporan selesai'],
                        ];
                    @endphp
                    <div class="layanan-form-panel reveal">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-4 hairline-bottom">
                            <div>
                                <span class="tracking-dl-label">Nomor Tiket</span>
                                <div class="d-flex flex-wrap align-items-center gap-2">
                                    <h3 class="h5 font-editorial text-navy mb-0">{{ $hasil['tiket'] }}</h3>
                                    <x-copy-code-button
                                        :code="$hasil['tiket']"
                                        label="Salin Kode"
                                        aria-label="Salin nomor tiket {{ $hasil['tiket'] }}" />
                                </div>
                            </div>
                            <span class="badge-status {{ $statusBadge }}">{{ $hasil['status'] }}</span>
                        </div>

                        <div class="mb-4 pb-3 hairline-bottom" aria-label="Timeline status laporan">
                            <span class="tracking-dl-label d-block mb-2">Timeline Status Laporan</span>
                            <div class="row g-2">
                                @foreach ($timelineLapor as $step)
                                    @php
                                        $isDone = $statusKode !== 'ditolak' && ($step['no'] < $tahapAktif || ($statusKode === 'selesai' && $step['no'] === 3));
                                        $isCurrent = $step['no'] === $tahapAktif && $statusKode !== 'selesai';
                                        $stepBorder = $isDone
                                            ? 'border-success bg-success-subtle'
                                            : ($isCurrent
                                                ? ($statusKode === 'ditolak' ? 'border-danger bg-danger-subtle' : 'border-primary bg-light')
                                                : 'border-secondary-subtle bg-white opacity-75');
                                    @endphp
                                    <div class="col-12 col-sm-4">
                                        <div class="p-2 rounded-2 border h-100 {{ $stepBorder }}">
                                            <div class="small fw-bold text-navy">{{ $step['no'] }}. {{ $step['judul'] }}</div>
                                            <div class="small text-muted-gov" style="font-size: 0.78rem;">{{ $step['ket'] }}</div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="tracking-result-grid">
                            <div>
                                <span class="tracking-dl-label">Kategori Laporan</span>
                                <p class="tracking-dl-value fw-semibold text-navy">{{ $hasil['kategori'] }}</p>
                            </div>
                            <div>
                                <span class="tracking-dl-label">Pelapor (Tersamar)</span>
                                <p class="tracking-dl-value">{{ $hasil['nama_tersamar'] }}</p>
                            </div>
                            <div>
                                <span class="tracking-dl-label">Status</span>
                                <p class="tracking-dl-value fw-semibold">{{ $hasil['status'] }}</p>
                            </div>
                            <div>
                                <span class="tracking-dl-label">Tanggal Masuk</span>
                                <p class="tracking-dl-value">{{ $hasil['tanggal'] }}</p>
                            </div>
                            <div class="pt-2" style="grid-column: 1 / -1;">
                                <span class="tracking-dl-label">Keterangan Status Publik</span>
                                <p class="tracking-dl-value text-muted-gov">{{ $hasil['keterangan_publik'] }}</p>
                            </div>
                        </div>
                    </div>
                @elseif ($tidakDitemukan)
                    <div class="layanan-notice-strip reveal" role="status">
                        <svg class="layanan-notice-icon" xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                            <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0"/>
                        </svg>
                        <div>
                            <h3 class="h6 fw-bold text-navy mb-1">Nomor Tiket "{{ $kodeInput }}" Tidak Terdaftar</h3>
                            <p class="small text-muted-gov mb-2">
                                Nomor tiket tidak terdaftar. Periksa kembali kode Anda atau hubungi kantor desa.
                            </p>
                            <a href="{{ route('elapor.index') }}" class="home-text-link">
                                <span>Buat Laporan Baru</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>

@endsection
