@extends('layouts.app')

@section('title', 'Pengaduan Warga (E-Lapor)')
@section('meta_description', 'Kanal pengaduan masyarakat dan penyampaian aspirasi warga kepada Pemerintah Desa Sukomulyo, Kecamatan Sepaku.')

@section('content')

    <x-page-header
        title="Pengaduan & Aspirasi Warga (E-Lapor)"
        lead="Sarana penyampaian laporan kondisi lingkungan, saran pembangunan, serta masukan pelayanan publik kepada Pemerintah Desa Sukomulyo."
        :breadcrumbs="[['label' => 'Layanan Publik'], ['label' => 'E-Lapor']]"
    />

    <nav class="desa-subnav" aria-label="Navigasi layanan E-Lapor">
        <div class="container py-2">
            <div class="konten-filter-bar">
                <a href="#form-elapor" class="konten-filter-chip is-active">Buat Laporan</a>
                <a href="{{ route('elapor.tracking') }}" class="konten-filter-chip">Lacak Tiket Laporan &rarr;</a>
                <a href="{{ route('esurat.index') }}" class="konten-filter-chip">Layanan E-Surat</a>
            </div>
        </div>
    </nav>

    <section id="form-elapor" class="home-section" aria-labelledby="elapor-form-title">
        <div class="container">
            <div class="layanan-notice-strip reveal">
                <svg class="layanan-notice-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                    <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16m.93-9.412-1 4.705c-.07.34.029.533.304.533.194 0 .487-.07.686-.246l-.088.416c-.287.346-.92.598-1.465.598-.703 0-1.002-.422-.808-1.319l.738-3.468c.064-.293.006-.399-.287-.47l-.451-.081.082-.381 2.29-.287zM8 5.5a1 1 0 1 1 0-2 1 1 0 0 1 0 2"/>
                </svg>
                <div class="small text-muted-gov">
                    <strong class="text-navy">Kanal Pengaduan Resmi:</strong>
                    Laporan yang dikirim akan tersimpan di sistem dan menghasilkan nomor tiket resmi untuk dipantau melalui halaman
                    <a href="{{ route('elapor.tracking') }}" class="text-primary fw-semibold">Lacak Tiket Laporan</a>.
                </div>
            </div>

            @if (session('elapor_success'))
                @php
                    $tiket = session('elapor_success');
                    $urlLacakTiket = route('elapor.tracking', ['tiket' => $tiket['tiket']]);
                    $waUrlLapor = ! empty($adminWhatsapp)
                        ? 'https://wa.me/' . $adminWhatsapp . '?text=' . urlencode(
                            "Halo Admin Desa Sukomulyo, saya telah mengirim E-Lapor.\n" .
                            "Nomor Tiket: {$tiket['tiket']}\n" .
                            "Lacak status: {$urlLacakTiket}"
                        )
                        : null;
                @endphp
                <div class="alert alert-success border border-success rounded-3 p-4 mb-4 shadow-sm" role="status" aria-live="polite">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                        <strong class="text-navy">Laporan Berhasil Diterima</strong>
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <span class="badge-status badge-status--info">Nomor Tiket: {{ $tiket['tiket'] }}</span>
                            <x-copy-code-button
                                :code="$tiket['tiket']"
                                label="Salin Kode"
                                aria-label="Salin nomor tiket {{ $tiket['tiket'] }}" />
                        </div>
                    </div>
                    <p class="small mb-1">
                        Judul: <strong>{{ $tiket['judul'] }}</strong> ({{ $tiket['kategori'] }})
                    </p>
                    <p class="small text-muted-gov mb-3">
                        <strong>Penting:</strong> Simpan nomor tiket ini dengan baik untuk melacak tindak lanjut. Apabila kode hilang, silakan hubungi Kantor Desa Sukomulyo.
                    </p>
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <a href="{{ $urlLacakTiket }}" class="btn btn-gov-primary btn-sm">
                            Lacak Status Tiket Ini &rarr;
                        </a>
                        @if ($waUrlLapor)
                            <a href="{{ $waUrlLapor }}" target="_blank" rel="noopener" class="btn btn-success btn-sm">
                                Konfirmasi via WhatsApp
                            </a>
                        @endif
                    </div>
                </div>
            @endif

            <div class="row g-4 g-lg-5 align-items-start">
                <div class="col-lg-7 reveal">
                    <div class="layanan-form-panel">
                        <span class="home-eyebrow">Formulir Pengaduan</span>
                        <h2 id="elapor-form-title" class="h4 font-editorial text-navy mb-4">Sampaikan Laporan atau Aspirasi</h2>

                        <form action="{{ route('elapor.store') }}" method="POST" enctype="multipart/form-data" novalidate>
                            @csrf
                            <div class="d-none" aria-hidden="true">
                                <input type="text" name="website_url" tabindex="-1" autocomplete="off">
                            </div>
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label for="kategori_laporan" class="form-label fw-semibold small text-navy">Kategori Laporan <span class="text-danger">*</span></label>
                                    <select id="kategori_laporan" name="kategori_laporan" class="form-select @error('kategori_laporan') is-invalid @enderror" required>
                                        <option value="">-- Pilih Kategori --</option>
                                        @foreach ($kategoriLaporan as $kode => $label)
                                            <option value="{{ $kode }}" @selected(old('kategori_laporan') === $kode)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    @error('kategori_laporan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="lokasi" class="form-label fw-semibold small text-navy">Lokasi Kejadian / Wilayah <span class="text-danger">*</span></label>
                                    <input type="text" id="lokasi" name="lokasi" value="{{ old('lokasi') }}" class="form-control @error('lokasi') is-invalid @enderror" placeholder="RT 02, Dusun II" required>
                                    @error('lokasi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label for="judul_laporan" class="form-label fw-semibold small text-navy">Judul Laporan / Aspirasi <span class="text-danger">*</span></label>
                                    <input type="text" id="judul_laporan" name="judul_laporan" value="{{ old('judul_laporan') }}" class="form-control @error('judul_laporan') is-invalid @enderror" placeholder="Ringkasan singkat topik laporan" required>
                                    @error('judul_laporan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label for="isi_laporan" class="form-label fw-semibold small text-navy">Uraian Lengkap <span class="text-danger">*</span></label>
                                    <textarea id="isi_laporan" name="isi_laporan" rows="4" class="form-control @error('isi_laporan') is-invalid @enderror" placeholder="Jelaskan kronologi, kondisi lapangan, atau saran yang ingin disampaikan..." required>{{ old('isi_laporan') }}</textarea>
                                    @error('isi_laporan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label for="lampiran" class="form-label fw-semibold small text-navy">Lampiran Foto / Dokumen Pendukung (Opsional)</label>
                                    <input type="file" id="lampiran" name="lampiran" accept=".jpg,.jpeg,.png,.pdf" class="form-control @error('lampiran') is-invalid @enderror">
                                    <div class="form-text">Format JPG, JPEG, PNG, atau PDF. Maksimal 2 MB. Disimpan secara privat untuk verifikasi petugas desa.</div>
                                    @error('lampiran')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="nama_pelapor" class="form-label fw-semibold small text-navy">Nama Pelapor (Opsional)</label>
                                    <input type="text" id="nama_pelapor" name="nama_pelapor" value="{{ old('nama_pelapor') }}" class="form-control @error('nama_pelapor') is-invalid @enderror" placeholder="Kosongkan jika ingin anonim">
                                    @error('nama_pelapor')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="kontak_pelapor" class="form-label fw-semibold small text-navy">Nomor HP / Email Kontak <span class="text-danger">*</span></label>
                                    <input type="text" id="kontak_pelapor" name="kontak_pelapor" value="{{ old('kontak_pelapor') }}" class="form-control @error('kontak_pelapor') is-invalid @enderror" placeholder="Untuk konfirmasi tindak lanjut" required>
                                    @error('kontak_pelapor')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <div class="form-check py-2">
                                        <input
                                            type="checkbox"
                                            id="persetujuan"
                                            name="persetujuan"
                                            value="1"
                                            class="form-check-input @error('persetujuan') is-invalid @enderror"
                                            @checked(old('persetujuan'))
                                            required>
                                        <label for="persetujuan" class="form-check-label small text-dark" style="line-height: 1.5;">
                                            Saya telah membaca dan menyetujui
                                            <a href="{{ route('privasi.index') }}" target="_blank" rel="noopener noreferrer" class="text-primary fw-semibold">Kebijakan Privasi</a>
                                            serta memberikan persetujuan pemrosesan data pribadi saya untuk keperluan layanan ini.
                                        </label>
                                        @error('persetujuan')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-12 pt-1 d-flex flex-wrap gap-3 align-items-center">
                                    <button type="submit" class="btn btn-gov-primary">Kirim Laporan</button>
                                    <a href="{{ route('elapor.tracking') }}" class="home-text-link">
                                        <span>Sudah punya nomor tiket? Lacak di sini</span>
                                        <span aria-hidden="true">&rarr;</span>
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <aside class="col-lg-5 reveal">
                    <div class="layanan-sidebar-block" id="lacak-tiket-cepat">
                        <span class="home-eyebrow">Pantau Pengaduan</span>
                        <h3 class="h5 font-editorial text-navy mb-2">Lacak Tiket Laporan Pengaduan</h3>
                        <p class="small text-muted-gov mb-3">
                            Sudah pernah mengirim laporan? Masukkan nomor tiket Anda untuk memantau status verifikasi dan tanggapan perangkat desa.
                        </p>
                        <form action="{{ route('elapor.tracking') }}" method="GET" class="d-grid gap-2">
                            <label for="tiket_cepat" class="form-label fw-semibold small text-navy mb-0">Nomor Tiket Laporan</label>
                            <input type="text" id="tiket_cepat" name="tiket" class="form-control" placeholder="Contoh: LPR-20270102-ABCD1234" required>
                            <button type="submit" class="btn btn-gov-primary w-100 mt-1">
                                Lacak Tiket Laporan
                            </button>
                        </form>
                    </div>

                    <div class="layanan-sidebar-block">
                        <span class="home-eyebrow">Mekanisme Penanganan</span>
                        <h3 class="h5 font-editorial text-navy mb-3">Alur Tindak Lanjut E-Lapor</h3>
                        <ol class="home-service-steps mb-4">
                            <li>
                                <strong>Pengiriman Laporan</strong>
                                <span>Warga mengisi kategori, lokasi kejadian, dan uraian laporan dengan jelas.</span>
                            </li>
                            <li>
                                <strong>Penerbitan Nomor Tiket</strong>
                                <span>Sistem menerbitkan nomor tiket unik sebagai bukti pelaporan.</span>
                            </li>
                            <li>
                                <strong>Verifikasi &amp; Penanganan</strong>
                                <span>Perangkat desa terkait meninjau laporan dan memperbarui status tindak lanjut.</span>
                            </li>
                        </ol>
                        <a href="{{ route('elapor.tracking') }}" class="btn btn-gov-outline w-100">
                            Buka Halaman Lacak Tiket
                        </a>
                    </div>
                </aside>
            </div>
        </div>
    </section>

@endsection
