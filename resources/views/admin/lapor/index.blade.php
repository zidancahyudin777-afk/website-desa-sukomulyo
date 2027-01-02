@extends('layouts.admin')

@section('title', 'Kelola Pengaduan E-Lapor')

@section('content')
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <span class="editorial-eyebrow">Aspirasi &amp; Pengaduan Warga</span>
                <h1 class="editorial-title mb-0">Daftar Pengaduan E-Lapor</h1>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-gov-outline">Kembali ke Dashboard</a>
        </div>

        @if (session('admin_status'))
            <div class="alert alert-success border rounded-2 mb-4" role="status">
                {{ session('admin_status') }}
            </div>
        @endif

        <div class="desa-info-card mb-4">
            <form action="{{ route('admin.lapor.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label for="filter_status" class="form-label fw-semibold small text-navy mb-1">Status</label>
                    <select name="status" id="filter_status" class="form-select">
                        <option value="">Semua Status</option>
                        @foreach ($statusList as $val => $lbl)
                            <option value="{{ $val }}" @selected($statusAktif === $val)>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="filter_kategori" class="form-label fw-semibold small text-navy mb-1">Kategori</label>
                    <select name="kategori" id="filter_kategori" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach ($kategoriLaporan as $val => $lbl)
                            <option value="{{ $val }}" @selected($kategoriAktif === $val)>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="search_q" class="form-label fw-semibold small text-navy mb-1">Cari Kode Tiket / Pelapor</label>
                    <input type="text" id="search_q" name="q" value="{{ $kataKunci }}" class="form-control" placeholder="Masukkan LPR-... atau nama">
                </div>
                <div class="col-auto d-flex gap-2">
                    <button type="submit" class="btn btn-gov-primary">Terapkan</button>
                    @if ($statusAktif !== '' || $kategoriAktif !== '' || $kataKunci !== '')
                        <a href="{{ route('admin.lapor.index') }}" class="btn btn-gov-outline">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        <div class="desa-table-card mb-4">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Kode Tiket</th>
                            <th>Pelapor</th>
                            <th>Kategori</th>
                            <th>Tanggal</th>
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
                                    <div class="small text-muted-gov">{{ $lapor->judul_laporan }}</div>
                                </td>
                                <td class="small">{{ $kategoriLaporan[$lapor->kategori_laporan] ?? $lapor->kategori_laporan }}</td>
                                <td class="small text-muted-gov">{{ $lapor->created_at ? $lapor->created_at->timezone('Asia/Makassar')->format('d/m/Y H:i') . ' WITA' : '-' }}</td>
                                <td>
                                    <span class="badge-status {{ $badgeClass }}">{{ $statusList[$lapor->status] ?? ucfirst($lapor->status) }}</span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('admin.lapor.show', $lapor) }}" class="btn btn-gov-outline btn-sm">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted-gov py-4">Tidak ada laporan warga yang sesuai.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="d-flex justify-content-center">
            {{ $daftarPengaduan->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection
