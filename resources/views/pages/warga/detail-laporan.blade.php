@extends('layouts.app')

@section('title', 'Detail Laporan ' . $laporan->nomor_tiket)

@section('content')

    <x-page-header
        title="Detail Laporan E-Lapor"
        :lead="'Nomor Tiket: ' . $laporan->nomor_tiket"
        :breadcrumbs="[['label' => 'Riwayat Warga', 'url' => route('warga.riwayat')], ['label' => $laporan->nomor_tiket]]"
    />

    <section class="home-section">
        <div class="container">
            <div class="tracking-wrap">
                <div class="mb-3">
                    <a href="{{ route('warga.riwayat') }}" class="btn btn-gov-outline btn-sm">&larr; Kembali ke Riwayat</a>
                </div>

                @php
                    $badgeClass = match ($laporan->status) {
                        'selesai' => 'badge-status--success',
                        'diproses' => 'badge-status--info',
                        'ditolak' => 'badge-status--danger',
                        default => 'badge-status--warning',
                    };
                @endphp

                <div class="layanan-form-panel">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-4 hairline-bottom">
                        <div>
                            <span class="tracking-dl-label">Nomor Tiket</span>
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <h2 class="h5 font-editorial text-navy mb-0">{{ $laporan->nomor_tiket }}</h2>
                                <x-copy-code-button
                                    :code="$laporan->nomor_tiket"
                                    aria-label="Salin nomor tiket {{ $laporan->nomor_tiket }}" />
                            </div>
                        </div>
                        <span class="badge-status {{ $badgeClass }}">{{ $statusLaporan[$laporan->status] ?? ucfirst($laporan->status) }}</span>
                    </div>

                    <div class="tracking-result-grid">
                        <div style="grid-column: 1 / -1;">
                            <span class="tracking-dl-label">Judul Laporan</span>
                            <p class="tracking-dl-value fw-semibold text-navy">{{ $laporan->judul_laporan }}</p>
                        </div>
                        <div>
                            <span class="tracking-dl-label">Kategori</span>
                            <p class="tracking-dl-value">{{ $kategoriLaporan[$laporan->kategori_laporan] ?? $laporan->kategori_laporan }}</p>
                        </div>
                        <div>
                            <span class="tracking-dl-label">Waktu Laporan</span>
                            <p class="tracking-dl-value">{{ $laporan->created_at ? $laporan->created_at->timezone('Asia/Makassar')->format('d/m/Y H:i') . ' WITA' : '-' }}</p>
                        </div>
                        <div style="grid-column: 1 / -1;">
                            <span class="tracking-dl-label">Lokasi Kejadian</span>
                            <p class="tracking-dl-value">{{ $laporan->lokasi }}</p>
                        </div>
                        <div style="grid-column: 1 / -1;">
                            <span class="tracking-dl-label">Isi Laporan</span>
                            <p class="tracking-dl-value">{{ $laporan->isi_laporan }}</p>
                        </div>
                        <div style="grid-column: 1 / -1;">
                            <span class="tracking-dl-label">Status Lampiran</span>
                            <p class="tracking-dl-value text-muted-gov">{{ $laporan->lampiran_path ? 'Terunggah (disimpan aman)' : 'Tidak ada lampiran' }}</p>
                        </div>
                        <div class="pt-2" style="grid-column: 1 / -1;">
                            <span class="tracking-dl-label">Tanggapan Petugas</span>
                            <p class="tracking-dl-value text-muted-gov">{{ $laporan->tanggapan_admin ?: 'Laporan telah tersimpan di sistem dan menunggu peninjauan perangkat desa.' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
