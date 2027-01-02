@extends('layouts.admin')

@section('title', 'Kelola Permohonan E-Surat')

@section('content')
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <span class="editorial-eyebrow">Layanan Administrasi Warga</span>
                <h1 class="editorial-title mb-0">Daftar Permohonan E-Surat</h1>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-gov-outline">Kembali ke Dashboard</a>
        </div>

        @if (session('admin_status'))
            <div class="alert alert-success border rounded-2 mb-4" role="status">
                {{ session('admin_status') }}
            </div>
        @endif

        <div class="desa-info-card mb-4">
            <form action="{{ route('admin.surat.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label for="filter_jenis" class="form-label fw-semibold small text-navy mb-1">Jenis Surat</label>
                    <select name="jenis" id="filter_jenis" class="form-select">
                        <option value="">Semua Jenis</option>
                        @foreach ($jenisSuratPerKategori as $grup)
                            @if (count($grup['items']) > 0)
                                <optgroup label="{{ $grup['label'] }}">
                                    @foreach ($grup['items'] as $slug => $item)
                                        <option value="{{ $slug }}" @selected(($jenisAktif ?? '') === $slug)>{{ $item['nama'] }}</option>
                                    @endforeach
                                </optgroup>
                            @endif
                        @endforeach
                        <option value="lainnya" @selected(($jenisAktif ?? '') === 'lainnya')>Lainnya / Data Lama</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="filter_status" class="form-label fw-semibold small text-navy mb-1">Status Permohonan</label>
                    <select name="status" id="filter_status" class="form-select">
                        <option value="">Semua Status</option>
                        @foreach ($statusList as $val => $lbl)
                            <option value="{{ $val }}" @selected($statusAktif === $val)>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="search_q" class="form-label fw-semibold small text-navy mb-1">Cari Nama Pemohon / No. Registrasi</label>
                    <input type="text" id="search_q" name="q" value="{{ $kataKunci }}" class="form-control" placeholder="Masukkan nama atau SRT-...">
                </div>
                <div class="col-auto d-flex gap-2">
                    <button type="submit" class="btn btn-gov-primary">Terapkan</button>
                    @if ($statusAktif !== '' || ($jenisAktif ?? '') !== '' || $kataKunci !== '')
                        <a href="{{ route('admin.surat.index') }}" class="btn btn-gov-outline">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        <div class="desa-table-card mb-4">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>No. Registrasi</th>
                            <th>Nama Pemohon</th>
                            <th>Jenis Surat</th>
                            <th>Tanggal Masuk</th>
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
                                    <div class="small text-muted-gov">{{ $surat->dusun }}</div>
                                </td>
                                <td>{{ $jenisSurat[$surat->jenis_surat]['nama'] ?? $surat->jenis_surat }}</td>
                                <td class="small text-muted-gov">{{ $surat->created_at ? $surat->created_at->timezone('Asia/Makassar')->format('d/m/Y H:i') . ' WITA' : '-' }}</td>
                                <td>
                                    <span class="badge-status {{ $badgeClass }}">{{ $statusList[$surat->status] ?? ucfirst($surat->status) }}</span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('admin.surat.show', $surat) }}" class="btn btn-gov-outline btn-sm">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted-gov py-4">Tidak ada permohonan surat yang sesuai.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="d-flex justify-content-center">
            {{ $daftarSurat->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection
