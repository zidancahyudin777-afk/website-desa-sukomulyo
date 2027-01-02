@extends('layouts.admin')

@section('title', 'Detail Pengaduan ' . $pengaduan->nomor_tiket)

@section('content')
    <div class="container-fluid px-0">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <span class="home-eyebrow">Detail Pengaduan E-Lapor</span>
                <h1 class="editorial-title mb-0">{{ $pengaduan->nomor_tiket }}</h1>
            </div>
            <a href="{{ route('admin.lapor.index') }}" class="btn btn-gov-outline">Kembali ke Daftar</a>
        </div>

        @if (session('admin_status'))
            <div class="alert alert-success border rounded-2 mb-4" role="status">
                {{ session('admin_status') }}
            </div>
        @endif

        <div class="row g-4 align-items-start">
            <div class="col-lg-7">
                <div class="layanan-form-panel">
                    <div class="pb-3 mb-4 hairline-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <h2 class="h5 font-editorial text-navy mb-0">Informasi Laporan Warga</h2>
                        @php
                            $badgeClass = match ($pengaduan->status) {
                                'selesai' => 'badge-status--success',
                                'diproses' => 'badge-status--info',
                                'ditolak' => 'badge-status--danger',
                                default => 'badge-status--warning',
                            };
                        @endphp
                        <span class="badge-status {{ $badgeClass }}">{{ $statusList[$pengaduan->status] ?? ucfirst($pengaduan->status) }}</span>
                    </div>

                    <div class="tracking-result-grid">
                        <div>
                            <span class="tracking-dl-label">Nomor Tiket</span>
                            <p class="tracking-dl-value fw-semibold text-navy admin-mono">{{ $pengaduan->nomor_tiket }}</p>
                        </div>
                        <div>
                            <span class="tracking-dl-label">Kategori</span>
                            <p class="tracking-dl-value fw-semibold">{{ $kategoriLaporan[$pengaduan->kategori_laporan] ?? $pengaduan->kategori_laporan }}</p>
                        </div>
                        <div style="grid-column: 1 / -1;">
                            <span class="tracking-dl-label">Judul Laporan</span>
                            <p class="tracking-dl-value fw-semibold text-navy">{{ $pengaduan->judul_laporan }}</p>
                        </div>
                        <div>
                            <span class="tracking-dl-label">Nama Pelapor</span>
                            <p class="tracking-dl-value">{{ $pengaduan->nama_pelapor }}</p>
                        </div>
                        <div>
                            <span class="tracking-dl-label">Kontak Pelapor (Terdekripsi)</span>
                            <p class="tracking-dl-value fw-semibold text-navy admin-mono">{{ $pengaduan->kontak_encrypted }}</p>
                        </div>
                        <div style="grid-column: 1 / -1;">
                            <span class="tracking-dl-label">Lokasi Kejadian</span>
                            <p class="tracking-dl-value">{{ $pengaduan->lokasi }}</p>
                        </div>
                        <div style="grid-column: 1 / -1;">
                            <span class="tracking-dl-label">Isi Laporan</span>
                            <p class="tracking-dl-value">{{ $pengaduan->isi_laporan }}</p>
                        </div>
                        <div style="grid-column: 1 / -1;">
                            <span class="tracking-dl-label">Lampiran Berkas (Privat)</span>
                            @if ($pengaduan->lampiran_path)
                                <p class="tracking-dl-value mb-0">
                                    <a href="{{ route('admin.berkas.unduh', ['modul' => 'lapor', 'id' => $pengaduan->id, 'kolom' => 'lampiran']) }}" class="btn btn-gov-outline btn-sm">Unduh Lampiran</a>
                                </p>
                            @else
                                <p class="tracking-dl-value text-muted-gov">Tidak ada berkas</p>
                            @endif
                        </div>
                        <div>
                            <span class="tracking-dl-label">Waktu Laporan</span>
                            <p class="tracking-dl-value text-muted-gov">{{ $pengaduan->created_at ? $pengaduan->created_at->timezone('Asia/Makassar')->format('d/m/Y H:i') . ' WITA' : '-' }}</p>
                        </div>
                        <div>
                            <span class="tracking-dl-label">Pembaruan Terakhir</span>
                            <p class="tracking-dl-value text-muted-gov">{{ $pengaduan->updated_at ? $pengaduan->updated_at->timezone('Asia/Makassar')->format('d/m/Y H:i') . ' WITA' : '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="layanan-form-panel">
                    <span class="home-eyebrow">Tindak Lanjut Petugas</span>
                    <h2 class="h5 font-editorial text-navy mb-3">Tanggapan &amp; Status Laporan</h2>

                    <form action="{{ route('admin.lapor.update', $pengaduan) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <div class="mb-4">
                            <label for="status" class="form-label fw-semibold small text-navy">Status Penanganan <span class="text-danger">*</span></label>
                            <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                                @foreach ($statusList as $val => $lbl)
                                    <option value="{{ $val }}" @selected(old('status', $pengaduan->status) === $val)>{{ $lbl }}</option>
                                @endforeach
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="tanggapan_admin" class="form-label fw-semibold small text-navy">Tanggapan Resmi Pemerintah Desa</label>
                            <textarea
                                id="tanggapan_admin"
                                name="tanggapan_admin"
                                rows="5"
                                maxlength="2000"
                                class="form-control @error('tanggapan_admin') is-invalid @enderror">{{ old('tanggapan_admin', $pengaduan->tanggapan_admin) }}</textarea>
                            @error('tanggapan_admin')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-gov-primary w-100">Simpan Tanggapan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
