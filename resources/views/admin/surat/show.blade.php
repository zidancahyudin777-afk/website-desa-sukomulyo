@extends('layouts.admin')

@section('title', 'Detail Permohonan ' . $surat->kode_referensi)

@section('content')
    <div class="container-fluid px-0">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <span class="home-eyebrow">Detail Permohonan E-Surat</span>
                <h1 class="editorial-title mb-0">{{ $surat->kode_referensi }}</h1>
            </div>
            <a href="{{ route('admin.surat.index') }}" class="btn btn-gov-outline">Kembali ke Daftar</a>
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
                        <h2 class="h5 font-editorial text-navy mb-0">Data Pemohon &amp; Permohonan</h2>
                        @php
                            $badgeClass = match ($surat->status) {
                                'selesai' => 'badge-status--success',
                                'diproses' => 'badge-status--info',
                                'ditolak' => 'badge-status--danger',
                                default => 'badge-status--warning',
                            };
                        @endphp
                        <span class="badge-status {{ $badgeClass }}">{{ $statusList[$surat->status] ?? ucfirst($surat->status) }}</span>
                    </div>

                    <div class="tracking-result-grid">
                        <div>
                            <span class="tracking-dl-label">No. Registrasi</span>
                            <p class="tracking-dl-value fw-semibold text-navy admin-mono">{{ $surat->kode_referensi }}</p>
                        </div>
                        <div>
                            <span class="tracking-dl-label">Jenis Surat</span>
                            <p class="tracking-dl-value fw-semibold">{{ $jenisSurat[$surat->jenis_surat]['nama'] ?? $surat->jenis_surat }}</p>
                        </div>
                        <div>
                            <span class="tracking-dl-label">Nama Lengkap</span>
                            <p class="tracking-dl-value fw-semibold">{{ $surat->nama_lengkap }}</p>
                        </div>
                        <div>
                            <span class="tracking-dl-label">Dusun</span>
                            <p class="tracking-dl-value">{{ $surat->dusun }}</p>
                        </div>
                        <div>
                            <span class="tracking-dl-label">NIK (Terdekripsi)</span>
                            <p class="tracking-dl-value fw-semibold text-navy admin-mono">{{ $surat->nik_encrypted }}</p>
                        </div>
                        <div>
                            <span class="tracking-dl-label">Nomor HP (Terdekripsi)</span>
                            <p class="tracking-dl-value fw-semibold text-navy admin-mono">{{ $surat->no_hp_encrypted }}</p>
                        </div>
                        <div style="grid-column: 1 / -1;">
                            <span class="tracking-dl-label">Alamat Lengkap</span>
                            <p class="tracking-dl-value">{{ $surat->alamat }}</p>
                        </div>
                        <div style="grid-column: 1 / -1;">
                            <span class="tracking-dl-label">Keperluan</span>
                            <p class="tracking-dl-value">{{ $surat->keperluan }}</p>
                        </div>
                        @if (is_array($surat->data_tambahan) && count($surat->data_tambahan) > 0)
                            @php
                                $fieldLabels = collect($jenisSurat[$surat->jenis_surat]['fields'] ?? [])->pluck('label', 'nama');
                            @endphp
                            @foreach ($surat->data_tambahan as $fieldKey => $fieldVal)
                                <div>
                                    <span class="tracking-dl-label">{{ $fieldLabels[$fieldKey] ?? ucwords(str_replace('_', ' ', $fieldKey)) }}</span>
                                    <p class="tracking-dl-value">{{ $fieldVal }}</p>
                                </div>
                            @endforeach
                        @endif
                        <div>
                            <span class="tracking-dl-label">Berkas KTP (Privat)</span>
                            @if ($surat->ktp_path)
                                <p class="tracking-dl-value mb-0">
                                    <a href="{{ route('admin.berkas.unduh', ['modul' => 'surat', 'id' => $surat->id, 'kolom' => 'ktp']) }}" class="btn btn-gov-outline btn-sm">Unduh Berkas KTP</a>
                                </p>
                            @else
                                <p class="tracking-dl-value text-muted-gov">Tidak ada berkas</p>
                            @endif
                        </div>
                        <div>
                            <span class="tracking-dl-label">Berkas KK (Privat)</span>
                            @if ($surat->kk_path)
                                <p class="tracking-dl-value mb-0">
                                    <a href="{{ route('admin.berkas.unduh', ['modul' => 'surat', 'id' => $surat->id, 'kolom' => 'kk']) }}" class="btn btn-gov-outline btn-sm">Unduh Berkas KK</a>
                                </p>
                            @else
                                <p class="tracking-dl-value text-muted-gov">Tidak ada berkas</p>
                            @endif
                        </div>
                        <div>
                            <span class="tracking-dl-label">Waktu Pengajuan</span>
                            <p class="tracking-dl-value text-muted-gov">{{ $surat->created_at ? $surat->created_at->format('d/m/Y H:i') . ' WITA' : '-' }}</p>
                        </div>
                        <div>
                            <span class="tracking-dl-label">Pembaruan Terakhir</span>
                            <p class="tracking-dl-value text-muted-gov">{{ $surat->updated_at ? $surat->updated_at->format('d/m/Y H:i') . ' WITA' : '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="layanan-form-panel">
                    <span class="home-eyebrow">Tindak Lanjut Petugas</span>
                    <h2 class="h5 font-editorial text-navy mb-3">Perbarui Status Permohonan</h2>

                    <form action="{{ route('admin.surat.update', $surat) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <div class="mb-4">
                            <label for="status" class="form-label fw-semibold small text-navy">Status Permohonan <span class="text-danger">*</span></label>
                            <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                                @foreach ($statusList as $val => $lbl)
                                    <option value="{{ $val }}" @selected(old('status', $surat->status) === $val)>{{ $lbl }}</option>
                                @endforeach
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="catatan_petugas" class="form-label fw-semibold small text-navy">Catatan Petugas</label>
                            <textarea
                                id="catatan_petugas"
                                name="catatan_petugas"
                                rows="4"
                                maxlength="1000"
                                class="form-control @error('catatan_petugas') is-invalid @enderror">{{ old('catatan_petugas', $surat->catatan_petugas) }}</textarea>
                            @error('catatan_petugas')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Wajib diisi apabila status permohonan diubah menjadi Ditolak.</div>
                        </div>

                        <button type="submit" class="btn btn-gov-primary w-100">Simpan Perubahan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
