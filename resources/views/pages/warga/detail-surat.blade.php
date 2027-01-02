@extends('layouts.app')

@section('title', 'Detail Permohonan ' . $surat->kode_referensi)

@section('content')

    <x-page-header
        title="Detail Permohonan Surat"
        :lead="'Kode Referensi: ' . $surat->kode_referensi"
        :breadcrumbs="[['label' => 'Riwayat Warga', 'url' => route('warga.riwayat')], ['label' => $surat->kode_referensi]]"
    />

    <section class="home-section">
        <div class="container">
            <div class="tracking-wrap">
                <div class="mb-3">
                    <a href="{{ route('warga.riwayat') }}" class="btn btn-gov-outline btn-sm">&larr; Kembali ke Riwayat</a>
                </div>

                @php
                    $badgeClass = match ($surat->status) {
                        'selesai' => 'badge-status--success',
                        'diproses' => 'badge-status--info',
                        'ditolak' => 'badge-status--danger',
                        default => 'badge-status--warning',
                    };
                    $fieldLabels = collect($jenisSurat[$surat->jenis_surat]['fields'] ?? [])->pluck('label', 'nama');
                @endphp

                <div class="layanan-form-panel">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-4 hairline-bottom">
                        <div>
                            <span class="tracking-dl-label">Kode Referensi</span>
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <h2 class="h5 font-editorial text-navy mb-0">{{ $surat->kode_referensi }}</h2>
                                <x-copy-code-button
                                    :code="$surat->kode_referensi"
                                    aria-label="Salin kode referensi {{ $surat->kode_referensi }}" />
                            </div>
                        </div>
                        <span class="badge-status {{ $badgeClass }}">{{ $statusSurat[$surat->status] ?? ucfirst($surat->status) }}</span>
                    </div>

                    <div class="tracking-result-grid">
                        <div>
                            <span class="tracking-dl-label">Jenis Surat</span>
                            <p class="tracking-dl-value fw-semibold text-navy">{{ $jenisSurat[$surat->jenis_surat]['nama'] ?? $surat->jenis_surat }}</p>
                        </div>
                        <div>
                            <span class="tracking-dl-label">Nama Pemohon</span>
                            <p class="tracking-dl-value">{{ $surat->nama_lengkap }}</p>
                        </div>
                        <div>
                            <span class="tracking-dl-label">Wilayah Dusun</span>
                            <p class="tracking-dl-value">{{ $surat->dusun }}</p>
                        </div>
                        <div>
                            <span class="tracking-dl-label">Waktu Pengajuan</span>
                            <p class="tracking-dl-value">{{ $surat->created_at ? $surat->created_at->timezone('Asia/Makassar')->format('d/m/Y H:i') . ' WITA' : '-' }}</p>
                        </div>
                        <div style="grid-column: 1 / -1;">
                            <span class="tracking-dl-label">Alamat</span>
                            <p class="tracking-dl-value">{{ $surat->alamat }}</p>
                        </div>
                        <div style="grid-column: 1 / -1;">
                            <span class="tracking-dl-label">Keperluan</span>
                            <p class="tracking-dl-value">{{ $surat->keperluan }}</p>
                        </div>
                        @php
                            $dataTampilWarga = $surat->dataTambahanTampil();
                            $berkasTambahanWarga = $surat->berkasTambahan();
                            $berkasLabelsWarga = config('surat.berkas_labels', []);
                        @endphp
                        @if (count($dataTampilWarga) > 0)
                            @foreach ($dataTampilWarga as $fieldKey => $fieldVal)
                                <div>
                                    <span class="tracking-dl-label">{{ $fieldLabels[$fieldKey] ?? ucwords(str_replace('_', ' ', $fieldKey)) }}</span>
                                    <p class="tracking-dl-value">{{ $fieldVal }}</p>
                                </div>
                            @endforeach
                        @endif
                        <div>
                            <span class="tracking-dl-label">Status Berkas KTP</span>
                            <p class="tracking-dl-value text-muted-gov">{{ $surat->ktp_path ? 'Terunggah (disimpan aman)' : 'Tidak ada berkas' }}</p>
                        </div>
                        <div>
                            <span class="tracking-dl-label">Status Berkas KK</span>
                            <p class="tracking-dl-value text-muted-gov">{{ $surat->kk_path ? 'Terunggah (disimpan aman)' : 'Tidak ada berkas' }}</p>
                        </div>
                        @foreach ($berkasTambahanWarga as $kodeBerkas => $pathBerkas)
                            <div>
                                <span class="tracking-dl-label">Status {{ $berkasLabelsWarga[$kodeBerkas] ?? ucwords(str_replace('_', ' ', $kodeBerkas)) }}</span>
                                <p class="tracking-dl-value text-muted-gov">Terunggah (disimpan aman)</p>
                            </div>
                        @endforeach
                        <div class="pt-2" style="grid-column: 1 / -1;">
                            <span class="tracking-dl-label">Catatan Petugas</span>
                            <p class="tracking-dl-value text-muted-gov">{{ $surat->catatan_petugas ?: 'Menunggu verifikasi berkas oleh perangkat desa.' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
