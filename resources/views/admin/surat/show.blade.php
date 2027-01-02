@extends('layouts.admin')

@section('title', 'Detail Permohonan ' . $surat->kode_referensi)

@section('content')
    <div class="container-fluid px-0">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <span class="home-eyebrow">Detail Permohonan E-Surat</span>
                <h1 class="editorial-title mb-0">{{ $surat->kode_referensi }}</h1>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.surat.cetak', $surat) }}" target="_blank" rel="noopener" class="btn btn-gov-primary">Cetak Surat Resmi</a>
                <a href="{{ route('admin.surat.index') }}" class="btn btn-gov-outline">Kembali ke Daftar</a>
            </div>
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
                        @php
                            $dataTampil = $surat->dataTambahanTampil();
                            $fieldLabels = collect($jenisSurat[$surat->jenis_surat]['fields'] ?? [])->pluck('label', 'nama');
                            $berkasLabels = config('surat.berkas_labels', []);
                            $berkasTambahan = $surat->berkasTambahan();
                            $extraCodes = collect($jenisSurat[$surat->jenis_surat]['syarat_berkas'] ?? [])
                                ->pluck('kode')
                                ->reject(fn ($k) => in_array($k, ['ktp', 'kk'], true))
                                ->merge(array_keys($berkasTambahan))
                                ->unique()
                                ->values();
                        @endphp
                        @if (count($dataTampil) > 0)
                            @foreach ($dataTampil as $fieldKey => $fieldVal)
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
                        @foreach ($extraCodes as $kodeBerkas)
                            @php
                                $labelBerkas = $berkasLabels[$kodeBerkas] ?? ucwords(str_replace('_', ' ', $kodeBerkas));
                                $pathBerkas = $berkasTambahan[$kodeBerkas] ?? null;
                            @endphp
                            <div>
                                <span class="tracking-dl-label">{{ $labelBerkas }} (Privat)</span>
                                @if ($pathBerkas)
                                    <p class="tracking-dl-value mb-0">
                                        <a href="{{ route('admin.berkas.unduh', ['modul' => 'surat', 'id' => $surat->id, 'kolom' => $kodeBerkas]) }}" class="btn btn-gov-outline btn-sm">Unduh {{ $labelBerkas }}</a>
                                    </p>
                                @else
                                    <p class="tracking-dl-value text-muted-gov">Tidak ada berkas</p>
                                @endif
                            </div>
                        @endforeach
                        <div>
                            <span class="tracking-dl-label">Waktu Pengajuan</span>
                            <p class="tracking-dl-value text-muted-gov">{{ $surat->created_at ? $surat->created_at->timezone('Asia/Makassar')->format('d/m/Y H:i') . ' WITA' : '-' }}</p>
                        </div>
                        <div>
                            <span class="tracking-dl-label">Pembaruan Terakhir</span>
                            <p class="tracking-dl-value text-muted-gov">{{ $surat->updated_at ? $surat->updated_at->timezone('Asia/Makassar')->format('d/m/Y H:i') . ' WITA' : '-' }}</p>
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

        <div class="row g-4 mt-1">
            <div class="col-12">
                <div class="layanan-form-panel">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-4 hairline-bottom">
                        <div>
                            <span class="home-eyebrow">Template Cetak Resmi</span>
                            <h2 class="h5 font-editorial text-navy mb-0">Edit Data Cetak — {{ $cetakMeta['judul_surat'] ?? 'SURAT KETERANGAN' }}</h2>
                        </div>
                        <a href="{{ route('admin.surat.cetak', $surat) }}" target="_blank" rel="noopener" class="btn btn-gov-outline btn-sm">
                            Pratinjau &amp; Cetak &rarr;
                        </a>
                    </div>

                    @error('cetak')
                        <div class="alert alert-danger small mb-3" role="alert">{{ $message }}</div>
                    @enderror

                    <form action="{{ route('admin.surat.cetak-data.update', $surat) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <div class="row g-3">
                            @foreach ($cetakFields as $field)
                                @php
                                    $key = $field['key'];
                                    $tipe = $field['tipe'] ?? 'text';
                                    $val = old('cetak.' . $key, $cetakValues[$key] ?? '');
                                @endphp
                                <div class="{{ $tipe === 'textarea' ? 'col-12' : 'col-md-6' }}">
                                    <label for="cetak_{{ $key }}" class="form-label fw-semibold small text-navy">
                                        {{ $field['label'] }}
                                        @if (! empty($field['wajib']))
                                            <span class="text-danger">*</span>
                                        @endif
                                    </label>

                                    @if ($tipe === 'textarea')
                                        <textarea
                                            id="cetak_{{ $key }}"
                                            name="cetak[{{ $key }}]"
                                            rows="3"
                                            maxlength="{{ $field['max_length'] ?? 1000 }}"
                                            class="form-control @error('cetak.' . $key) is-invalid @enderror"
                                            placeholder="{{ $field['placeholder'] ?? '' }}"
                                            @required(! empty($field['wajib']))>{{ $val }}</textarea>
                                    @elseif ($tipe === 'date')
                                        <input
                                            type="date"
                                            id="cetak_{{ $key }}"
                                            name="cetak[{{ $key }}]"
                                            value="{{ $val }}"
                                            class="form-control @error('cetak.' . $key) is-invalid @enderror"
                                            @required(! empty($field['wajib']))>
                                    @else
                                        <input
                                            type="text"
                                            id="cetak_{{ $key }}"
                                            name="cetak[{{ $key }}]"
                                            value="{{ $val }}"
                                            maxlength="{{ $field['max_length'] ?? 255 }}"
                                            class="form-control @error('cetak.' . $key) is-invalid @enderror"
                                            placeholder="{{ $field['placeholder'] ?? '' }}"
                                            @required(! empty($field['wajib']))>
                                    @endif

                                    @error('cetak.' . $key)
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            @endforeach

                            <div class="col-12 pt-2 d-flex flex-wrap gap-2">
                                <button type="submit" class="btn btn-gov-primary">Simpan Data Cetak</button>
                                <a href="{{ route('admin.surat.cetak', $surat) }}" target="_blank" rel="noopener" class="btn btn-gov-outline">Buka Halaman Cetak</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
