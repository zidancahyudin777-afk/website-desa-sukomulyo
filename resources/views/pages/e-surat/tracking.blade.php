@extends('layouts.app')

@section('title', 'Cek Status Permohonan Surat')
@section('meta_description', 'Lacak status pengajuan surat keterangan administrasi warga Desa Sukomulyo menggunakan kode referensi E-Surat.')
@section('meta_robots', 'noindex, nofollow')

@section('content')

    <x-page-header
        title="Cek Status Permohonan Surat"
        lead="Masukkan kode referensi permohonan E-Surat untuk memantau perkembangan verifikasi dan status penyelesaian dari Pemerintah Desa Sukomulyo."
        :breadcrumbs="[['label' => 'E-Surat', 'url' => route('esurat.index')], ['label' => 'Cek Status Permohonan']]"
    />

    <nav class="desa-subnav" aria-label="Navigasi pelacakan E-Surat">
        <div class="container py-2">
            <div class="konten-filter-bar">
                <a href="{{ route('esurat.index') }}" class="konten-filter-chip">&larr; Ajukan Surat Baru</a>
                <a href="#pencarian-surat" class="konten-filter-chip is-active">Cek Kode Referensi</a>
                @if (auth('warga')->check())
                    <a href="{{ route('warga.riwayat') }}" class="konten-filter-chip">Riwayat Saya &rarr;</a>
                @endif
            </div>
        </div>
    </nav>

    <section id="pencarian-surat" class="home-section" aria-labelledby="lacak-surat-title">
        <div class="container">
            <div class="tracking-wrap">
                <div class="d-flex flex-wrap gap-2 mb-3" role="tablist" aria-label="Pilihan layanan E-Surat">
                    <a href="{{ route('esurat.index') }}" class="btn btn-gov-outline btn-sm" role="tab" aria-selected="false">
                        Ajukan Permohonan Surat
                    </a>
                    <a href="#pencarian-surat" class="btn btn-gov-primary btn-sm" role="tab" aria-selected="true">
                        Cek Kode Referensi / Lacak Status
                    </a>
                </div>

                <div class="layanan-form-panel mb-4 reveal">
                    <span class="home-eyebrow">Pencarian Permohonan</span>
                    <h2 id="lacak-surat-title" class="h4 font-editorial text-navy mb-3">Masukkan Kode Referensi Surat</h2>

                    <form action="{{ route('layanan.status-permohonan') }}" method="GET" class="row g-3 align-items-end">
                        <div class="col-sm-8">
                            <label for="kode" class="form-label fw-semibold small text-navy">Kode Referensi E-Surat</label>
                            <input type="text" id="kode" name="kode" value="{{ $kodeInput }}" class="form-control" placeholder="SRT-20261228-ABCD1234" required>
                        </div>
                        <div class="col-sm-4">
                            <button type="submit" class="btn btn-gov-primary w-100">Cek Status</button>
                        </div>
                    </form>
                </div>

                @if ($hasil)
                    @php
                        $statusKode = $hasil['status_kode'] ?? 'menunggu';
                        $statusBadge = match ($statusKode) {
                            'selesai' => 'badge-status--success',
                            'diproses' => 'badge-status--info',
                            'ditolak' => 'badge-status--danger',
                            default => 'badge-status--warning',
                        };
                        $tahapAktif = match ($statusKode) {
                            'selesai' => 4,
                            'diproses' => 3,
                            'ditolak' => 2,
                            default => 2,
                        };
                        $timelineSteps = [
                            ['no' => 1, 'judul' => 'Permohonan Masuk', 'ket' => 'Permohonan tercatat di sistem'],
                            ['no' => 2, 'judul' => 'Verifikasi Berkas', 'ket' => 'Pemeriksaan kelengkapan oleh petugas'],
                            ['no' => 3, 'judul' => 'Diproses & Dicetak', 'ket' => 'Pembuatan dan penandatanganan surat'],
                            ['no' => 4, 'judul' => 'Selesai & Siap Diambil', 'ket' => 'Surat siap diambil di Kantor Desa'],
                        ];
                    @endphp
                    <div class="layanan-form-panel reveal">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-4 hairline-bottom">
                            <div>
                                <span class="tracking-dl-label">Kode Referensi</span>
                                <div class="d-flex flex-wrap align-items-center gap-2">
                                    <h3 class="h5 font-editorial text-navy mb-0">{{ $hasil['kode'] }}</h3>
                                    <x-copy-code-button
                                        :code="$hasil['kode']"
                                        aria-label="Salin kode referensi {{ $hasil['kode'] }}" />
                                </div>
                            </div>
                            <span class="badge-status {{ $statusBadge }}">{{ $hasil['status'] }}</span>
                        </div>

                        <div class="mb-4 pb-3 hairline-bottom" aria-label="Timeline status permohonan">
                            <span class="tracking-dl-label d-block mb-2">Timeline Status Permohonan</span>
                            @if ($statusKode === 'ditolak')
                                <div class="alert alert-danger small mb-3" role="status">
                                    Permohonan tidak dapat dilanjutkan. Silakan periksa catatan petugas di bawah ini.
                                </div>
                            @endif
                            <div class="row g-2">
                                @foreach ($timelineSteps as $step)
                                    @php
                                        $isDone = $statusKode !== 'ditolak' && ($step['no'] < $tahapAktif || ($statusKode === 'selesai' && $step['no'] === 4));
                                        $isCurrent = $step['no'] === $tahapAktif && $statusKode !== 'selesai';
                                        $stepBorder = $isDone
                                            ? 'border-success bg-success-subtle'
                                            : ($isCurrent
                                                ? ($statusKode === 'ditolak' ? 'border-danger bg-danger-subtle' : 'border-primary bg-light')
                                                : 'border-secondary-subtle bg-white opacity-75');
                                    @endphp
                                    <div class="col-6 col-md-3">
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
                                <span class="tracking-dl-label">Jenis Surat</span>
                                <p class="tracking-dl-value fw-semibold text-navy">{{ $hasil['jenis_surat'] }}</p>
                            </div>
                            <div>
                                <span class="tracking-dl-label">Pemohon (Tersamar)</span>
                                <p class="tracking-dl-value">{{ $hasil['nama_tersamar'] }}</p>
                            </div>
                            <div>
                                <span class="tracking-dl-label">Status</span>
                                <p class="tracking-dl-value fw-semibold">{{ $hasil['status'] }}</p>
                            </div>
                            <div>
                                <span class="tracking-dl-label">Waktu Pengajuan</span>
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
                            <h3 class="h6 fw-bold text-navy mb-1">Kode Referensi "{{ $kodeInput }}" Tidak Terdaftar</h3>
                            <p class="small text-muted-gov mb-2">
                                Kode permohonan surat tidak ditemukan. Periksa kembali kode referensi Anda atau hubungi Kantor Desa Sukomulyo.
                            </p>
                            <a href="{{ route('esurat.index') }}" class="home-text-link">
                                <span>Ajukan Permohonan Surat Baru</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>

@endsection
