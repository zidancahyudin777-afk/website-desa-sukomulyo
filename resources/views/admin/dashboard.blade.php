@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="container-fluid px-0">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <span class="home-eyebrow">Ringkasan Operasional</span>
                <h1 class="editorial-title mb-0">Dashboard Pemerintah Desa</h1>
            </div>
            <span class="small text-muted-gov">Masuk sebagai: <strong class="text-navy">{{ auth()->user()->name }}</strong></span>
        </div>

        @if (session('admin_status'))
            <div class="alert alert-success border rounded-2 mb-4" role="status">
                {{ session('admin_status') }}
            </div>
        @endif

        {{-- Ringkasan Statistik Layanan & Konten --}}
        <div class="row g-3 mb-5">
            <div class="col-md-6 col-xl-4">
                <div class="admin-stat-card">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <span class="desa-info-card-kicker">Layanan E-Surat</span>
                            <div class="admin-stat-number">{{ $statistik['total_surat'] }}</div>
                        </div>
                        <span class="desa-stat-icon" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M4 0h5.293A1 1 0 0 1 10 .293L13.707 4a1 1 0 0 1 .293.707V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2m5.5 1.5v2a1 1 0 0 0 1 1h2z"/>
                            </svg>
                        </span>
                    </div>
                    <div class="d-flex flex-wrap gap-2 mt-3">
                        <span class="badge-status badge-status--warning">Menunggu: {{ $statistik['surat_menunggu'] }}</span>
                        <span class="badge-status badge-status--info">Diproses: {{ $statistik['surat_diproses'] }}</span>
                        <span class="badge-status badge-status--success">Selesai: {{ $statistik['surat_selesai'] }}</span>
                        <span class="badge-status badge-status--danger">Ditolak: {{ $statistik['surat_ditolak'] }}</span>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-4">
                <div class="admin-stat-card">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <span class="desa-info-card-kicker">Layanan E-Lapor</span>
                            <div class="admin-stat-number">{{ $statistik['total_pengaduan'] }}</div>
                        </div>
                        <span class="desa-stat-icon" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M2 1a1 1 0 0 0-1 1v8a1 1 0 0 0 1 1h9.586a2 2 0 0 1 1.414.586l2 2V2a1 1 0 0 0-1-1zm12-1a2 2 0 0 1 2 2v12.793a.5.5 0 0 1-.854.353l-2.853-2.853a1 1 0 0 0-.707-.293H2a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2z"/>
                            </svg>
                        </span>
                    </div>
                    <div class="d-flex flex-wrap gap-2 mt-3">
                        <span class="badge-status badge-status--warning">Diterima: {{ $statistik['pengaduan_baru'] }}</span>
                        <span class="badge-status badge-status--info">Diproses: {{ $statistik['pengaduan_diproses'] }}</span>
                        <span class="badge-status badge-status--success">Selesai: {{ $statistik['pengaduan_selesai'] }}</span>
                        <span class="badge-status badge-status--danger">Ditolak: {{ $statistik['pengaduan_ditolak'] }}</span>
                    </div>
                </div>
            </div>

            <div class="col-md-12 col-xl-4">
                <div class="admin-stat-card">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <span class="desa-info-card-kicker">Konten Publik</span>
                            <div class="admin-stat-number">
                                {{ $statistik['total_berita'] + $statistik['total_galeri'] + $statistik['total_wisata'] + $statistik['total_umkm'] + $statistik['total_karya'] }}
                            </div>
                        </div>
                        <span class="desa-stat-icon" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M0 2.5A1.5 1.5 0 0 1 1.5 1h11A1.5 1.5 0 0 1 14 2.5v10.528c0 .3-.05.654-.238.972h.738a.5.5 0 0 0 .5-.5v-9a.5.5 0 0 1 1 0v9a1.5 1.5 0 0 1-1.5 1.5H1.497A1.497 1.497 0 0 1 0 13.5z"/>
                            </svg>
                        </span>
                    </div>
                    <div class="small text-muted-gov mt-3">
                        Berita: <strong class="text-navy">{{ $statistik['total_berita'] }}</strong> &bull;
                        Galeri: <strong class="text-navy">{{ $statistik['total_galeri'] }}</strong> &bull;
                        Wisata: <strong class="text-navy">{{ $statistik['total_wisata'] }}</strong> &bull;
                        UMKM: <strong class="text-navy">{{ $statistik['total_umkm'] }}</strong> &bull;
                        Karya: <strong class="text-navy">{{ $statistik['total_karya'] }}</strong>
                    </div>
                </div>
            </div>
        </div>

        {{-- Antrean Surat Terbaru --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h2 class="h4 font-editorial text-navy mb-0">Antrean Surat Terbaru</h2>
            <a href="{{ route('admin.surat.index') }}" class="home-text-link">
                <span>Lihat semua</span>
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>

        <div class="desa-table-card mb-5">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>No. Registrasi</th>
                            <th>Pemohon</th>
                            <th>Jenis Surat</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($daftarSurat as $surat)
                            @php
                                $badgeClass = match ($surat->status) {
                                    'selesai' => 'badge-status--success',
                                    'diproses' => 'badge-status--info',
                                    'ditolak' => 'badge-status--danger',
                                    default => 'badge-status--warning',
                                };
                            @endphp
                            <tr>
                                <td class="fw-semibold text-navy">{{ $surat->kode_referensi }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $surat->nama_lengkap }}</div>
                                    <div class="small text-muted-gov">{{ $surat->dusun }} &bull; {{ $surat->created_at ? $surat->created_at->timezone('Asia/Makassar')->format('d/m/Y H:i') . ' WITA' : '-' }}</div>
                                </td>
                                <td>{{ $jenisSurat[$surat->jenis_surat]['nama'] ?? $surat->jenis_surat }}</td>
                                <td><span class="badge-status {{ $badgeClass }}">{{ ucfirst($surat->status) }}</span></td>
                                <td class="text-end">
                                    <a href="{{ route('admin.surat.show', $surat) }}" class="btn btn-gov-outline btn-sm">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted-gov py-4">Belum ada permohonan surat masuk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Antrean Laporan Terbaru --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h2 class="h4 font-editorial text-navy mb-0">Antrean Laporan Terbaru</h2>
            <a href="{{ route('admin.lapor.index') }}" class="home-text-link">
                <span>Lihat semua</span>
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>

        <div class="desa-table-card">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Kode Tiket</th>
                            <th>Pelapor &amp; Lokasi</th>
                            <th>Laporan</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($daftarPengaduan as $lapor)
                            @php
                                $badgeClass = match ($lapor->status) {
                                    'selesai' => 'badge-status--success',
                                    'diproses' => 'badge-status--info',
                                    'ditolak' => 'badge-status--danger',
                                    default => 'badge-status--warning',
                                };
                            @endphp
                            <tr>
                                <td class="fw-semibold text-navy">{{ $lapor->nomor_tiket }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $lapor->nama_pelapor }}</div>
                                    <div class="small text-muted-gov">{{ $lapor->lokasi }}</div>
                                </td>
                                <td>
                                    <div class="fw-semibold text-navy">{{ $lapor->judul_laporan }}</div>
                                    <div class="small text-muted-gov">{{ $kategoriLaporan[$lapor->kategori_laporan] ?? $lapor->kategori_laporan }}</div>
                                </td>
                                <td><span class="badge-status {{ $badgeClass }}">{{ ucfirst($lapor->status) }}</span></td>
                                <td class="text-end">
                                    <a href="{{ route('admin.lapor.show', $lapor) }}" class="btn btn-gov-outline btn-sm">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted-gov py-4">Belum ada pengaduan warga masuk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
