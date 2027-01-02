@extends('layouts.app')

@section('title', 'Pelayanan E-Surat')
@section('meta_description', 'Layanan permohonan surat keterangan administrasi kependudukan secara daring di Pemerintah Desa Sukomulyo, Kecamatan Sepaku.')

@section('content')

    <x-page-header
        title="Pelayanan Surat Keterangan (E-Surat)"
        lead="Formulir pengajuan surat pengantar dan surat keterangan administrasi secara daring untuk warga Desa Sukomulyo, Kecamatan Sepaku."
        :breadcrumbs="[['label' => 'Layanan Publik'], ['label' => 'E-Surat']]"
    />

    <nav class="desa-subnav" aria-label="Navigasi layanan E-Surat">
        <div class="container py-2">
            <div class="konten-filter-bar">
                <a href="#form-esurat" class="konten-filter-chip is-active">Ajukan Surat</a>
                <a href="{{ route('layanan.status-permohonan') }}" class="konten-filter-chip">Cek Kode Referensi</a>
                <a href="#daftar-persyaratan" class="konten-filter-chip">Jenis &amp; Persyaratan</a>
                <a href="{{ route('elapor.index') }}" class="konten-filter-chip">Layanan E-Lapor &rarr;</a>
            </div>
        </div>
    </nav>

    <section id="form-esurat" class="home-section" aria-labelledby="esurat-form-title">
        <div class="container">
            <div class="layanan-notice-strip reveal">
                <svg class="layanan-notice-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                    <path d="M5.338 1.59a61 61 0 0 0-2.837.856.48.48 0 0 0-.328.39c-.554 4.157.726 7.19 2.253 9.188a10.7 10.7 0 0 0 2.287 2.233c.346.244.652.42.893.533q.18.085.293.118a1 1 0 0 0 .101.025 1 1 0 0 0 .1-.025q.114-.034.294-.118c.24-.113.547-.29.893-.533a10.7 10.7 0 0 0 2.287-2.233c1.527-1.997 2.807-5.031 2.253-9.188a.48.48 0 0 0-.328-.39c-.651-.213-1.75-.56-2.837-.855C9.552 1.29 8.531 1.067 8 1.067c-.53 0-1.552.223-2.662.524z"/>
                </svg>
                <div class="small text-muted-gov">
                    <strong class="text-navy">Keamanan &amp; Privasi Data:</strong>
                    Data NIK dan nomor telepon pemohon dilindungi enkripsi pada sistem. Setelah mengirim permohonan, simpan kode referensi Anda dan bawa berkas asli (KTP &amp; KK) ke Kantor Kepala Desa Sukomulyo.
                </div>
            </div>

            @if (session('esurat_success'))
                @php
                    $sukses = session('esurat_success');
                    $urlLacakSurat = route('layanan.status-permohonan', ['kode' => $sukses['kode']]);
                    $waUrlSurat = ! empty($adminWhatsapp)
                        ? 'https://wa.me/' . $adminWhatsapp . '?text=' . urlencode(
                            "Halo Admin Desa Sukomulyo, saya telah mengajukan E-Surat.\n" .
                            "Kode Referensi: {$sukses['kode']}\n" .
                            "Lacak status: {$urlLacakSurat}"
                        )
                        : null;
                @endphp
                <div class="alert alert-success border border-success rounded-3 p-4 mb-4 shadow-sm" role="status" aria-live="polite" id="esurat-success-box">
                    <div class="text-center pb-3 mb-3 border-bottom border-success-subtle">
                        <span class="badge-status badge-status--success mb-2">Pengajuan Diterima</span>
                        <h2 class="h5 font-editorial text-navy mb-1">Permohonan Surat Berhasil Dicatat</h2>
                        <p class="small text-muted-gov mb-3">
                            <strong>Penting:</strong> Simpan atau catat kode referensi ini dengan baik. Apabila kode hilang, silakan hubungi atau datang langsung ke Kantor Desa Sukomulyo dengan membawa KTP asli.
                        </p>
                        <div class="d-inline-flex flex-wrap align-items-center justify-content-center gap-2 px-4 py-3 rounded-2 bg-white border border-success-subtle">
                            <span class="small text-muted-gov">Kode Referensi:</span>
                            <strong class="fs-4 font-monospace text-navy" id="esurat-kode-besar">{{ $sukses['kode'] }}</strong>
                            <x-copy-code-button
                                :code="$sukses['kode']"
                                label="Salin Kode"
                                aria-label="Salin kode referensi {{ $sukses['kode'] }}" />
                        </div>
                    </div>
                    <p class="small text-center mb-1">
                        Jenis Surat: <strong>{{ $sukses['jenis_surat'] }}</strong> &bull; Pemohon: <strong>{{ $sukses['nama_lengkap'] }}</strong> ({{ $sukses['dusun'] }})
                    </p>
                    <p class="small text-center text-muted-gov mb-3">
                        Waktu pengajuan: {{ $sukses['waktu'] }}.
                    </p>
                    @if (! empty($sukses['berkas_fisik']) && is_array($sukses['berkas_fisik']))
                        <div class="p-3 rounded-2 bg-white border border-success-subtle mb-3 text-start" id="esurat-success-fisik">
                            <div class="small fw-semibold text-navy mb-1">
                                Berkas fisik yang wajib diserahkan atau ditunjukkan saat verifikasi dan pengambilan surat di Kantor Desa:
                            </div>
                            <ul class="small text-muted-gov mb-0 ps-3">
                                @foreach ($sukses['berkas_fisik'] as $itemFisik)
                                    <li>{{ $itemFisik }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <div class="d-flex flex-wrap align-items-center justify-content-center gap-2">
                        <a href="{{ $urlLacakSurat }}" class="btn btn-gov-primary btn-sm">
                            Lacak Status Permohonan &rarr;
                        </a>
                        @if ($waUrlSurat)
                            <a href="{{ $waUrlSurat }}" target="_blank" rel="noopener" class="btn btn-success btn-sm">
                                Konfirmasi via WhatsApp
                            </a>
                        @endif
                    </div>
                </div>
            @endif

            <div class="esurat-split-grid">
                <div class="esurat-split-main reveal">
                    <div class="d-flex flex-wrap gap-2 mb-3" role="tablist" aria-label="Pilihan layanan E-Surat">
                        <a href="#form-esurat" class="btn btn-gov-primary btn-sm" role="tab" aria-selected="true">
                            Ajukan Permohonan Surat
                        </a>
                        <a href="{{ route('layanan.status-permohonan') }}" class="btn btn-gov-outline btn-sm" role="tab" aria-selected="false">
                            Cek Kode Referensi / Lacak Status
                        </a>
                    </div>

                    <div class="layanan-form-panel">
                        <span class="home-eyebrow">Formulir Permohonan</span>
                        <h2 id="esurat-form-title" class="h4 font-editorial text-navy mb-4">Isi Data Pengajuan Surat</h2>

                        @error('berkas_total')
                            <div class="alert alert-danger border rounded-2 small mb-4" role="alert">
                                {{ $message }}
                            </div>
                        @enderror

                        <form action="{{ route('esurat.store') }}" method="POST" enctype="multipart/form-data" novalidate>
                            @csrf
                            <div class="d-none" aria-hidden="true">
                                <input type="text" name="website_url" tabindex="-1" autocomplete="off">
                            </div>
                            <div class="row g-4">
                                <div class="col-12">
                                    <label for="jenis_surat" class="form-label fw-semibold small text-navy">Jenis Surat Keterangan <span class="text-danger">*</span></label>
                                    <select id="jenis_surat" name="jenis_surat" class="form-select @error('jenis_surat') is-invalid @enderror" required>
                                        <option value="">-- Pilih Jenis Surat --</option>
                                        @foreach ($jenisSuratPerKategori as $grup)
                                            @if (count($grup['items']) > 0)
                                                <optgroup label="{{ $grup['label'] }}">
                                                    @foreach ($grup['items'] as $kode => $item)
                                                        <option value="{{ $kode }}" @selected(old('jenis_surat') === $kode)>{{ $item['nama'] }}</option>
                                                    @endforeach
                                                </optgroup>
                                            @endif
                                        @endforeach
                                    </select>
                                    @error('jenis_surat')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Panel Syarat Berkas Ringkas (tampil pada layar mobile < 900px di bawah dropdown) --}}
                                <div class="col-12 d-none esurat-syarat-mobile-only" id="esurat-syarat-panel">
                                    <div class="p-3 rounded-2 border bg-light">
                                        <div class="small fw-semibold text-navy mb-1">Syarat &amp; Berkas untuk Jenis Surat Terpilih:</div>
                                        <ul class="small text-muted-gov mb-0 ps-3" id="esurat-syarat-list"></ul>
                                        <p class="small text-navy fw-semibold mt-2 mb-0 d-none" id="esurat-catatan-form"></p>
                                    </div>
                                </div>

                                {{-- Field Tambahan Dinamis per Jenis Surat --}}
                                <div class="col-12 d-none" id="esurat-dynamic-wrap">
                                    <div class="row g-3" id="esurat-dynamic-fields"></div>
                                </div>

                                <div class="col-md-6">
                                    <label for="nama_lengkap" class="form-label fw-semibold small text-navy">Nama Lengkap Pemohon <span class="text-danger">*</span></label>
                                    <input type="text" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap') }}" class="form-control @error('nama_lengkap') is-invalid @enderror" placeholder="Sesuai KTP" required>
                                    @error('nama_lengkap')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="nik" class="form-label fw-semibold small text-navy">NIK (16 Digit) <span class="text-danger">*</span></label>
                                    <input type="text" id="nik" name="nik" value="{{ old('nik') }}" maxlength="16" inputmode="numeric" class="form-control @error('nik') is-invalid @enderror" placeholder="6409xxxxxxxxxxxx" required>
                                    @error('nik')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="no_hp" class="form-label fw-semibold small text-navy">Nomor HP / WhatsApp <span class="text-danger">*</span></label>
                                    <input type="tel" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" class="form-control @error('no_hp') is-invalid @enderror" placeholder="08xxxxxxxxxx" required>
                                    @error('no_hp')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="dusun" class="form-label fw-semibold small text-navy">Wilayah Dusun <span class="text-danger">*</span></label>
                                    <select id="dusun" name="dusun" class="form-select @error('dusun') is-invalid @enderror" required>
                                        <option value="">-- Pilih Dusun --</option>
                                        @foreach (['Dusun I', 'Dusun II', 'Dusun III'] as $dusun)
                                            <option value="{{ $dusun }}" @selected(old('dusun') === $dusun)>{{ $dusun }}</option>
                                        @endforeach
                                    </select>
                                    @error('dusun')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label for="alamat" class="form-label fw-semibold small text-navy">Alamat Lengkap (RT / Dusun) <span class="text-danger">*</span></label>
                                    <input type="text" id="alamat" name="alamat" value="{{ old('alamat') }}" class="form-control @error('alamat') is-invalid @enderror" placeholder="RT 01, Dusun I, Desa Sukomulyo" required>
                                    @error('alamat')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label for="keperluan" class="form-label fw-semibold small text-navy">Keperluan / Keterangan Tambahan <span class="text-danger">*</span></label>
                                    <textarea id="keperluan" name="keperluan" rows="3" class="form-control @error('keperluan') is-invalid @enderror" placeholder="Jelaskan keperluan pengajuan surat secara singkat..." required>{{ old('keperluan') }}</textarea>
                                    @error('keperluan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="ktp" class="form-label fw-semibold small text-navy">Unggah Foto / Scan KTP <span class="text-danger">*</span></label>
                                    <input type="file" id="ktp" name="ktp" accept=".jpg,.jpeg,.png,.pdf" class="form-control @error('ktp') is-invalid @enderror" required>
                                    <div class="form-text">Format JPG, JPEG, PNG, atau PDF. Maksimal 2 MB. Disimpan secara privat.</div>
                                    @error('ktp')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="kk" class="form-label fw-semibold small text-navy">Unggah Foto / Scan KK <span class="text-danger">*</span></label>
                                    <input type="file" id="kk" name="kk" accept=".jpg,.jpeg,.png,.pdf" class="form-control @error('kk') is-invalid @enderror" required>
                                    <div class="form-text">Format JPG, JPEG, PNG, atau PDF. Maksimal 2 MB. Disimpan secara privat.</div>
                                    @error('kk')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Unggahan Berkas Tambahan Dinamis per Jenis Surat (Pengantar RT/RW, SKTM RT, Polisi, RS/Bidan) --}}
                                <div class="col-12 d-none" id="esurat-dynamic-files-wrap">
                                    <div class="row g-3" id="esurat-dynamic-files"></div>
                                </div>

                                {{-- Ringkasan Berkas Fisik Sebelum Submit --}}
                                <div class="col-12 d-none" id="esurat-ringkasan-fisik">
                                    <div class="p-3 rounded-2 border bg-light">
                                        <div class="small fw-semibold text-navy mb-1">
                                            Ringkasan Berkas Fisik (Diserahkan / Ditunjukkan saat Verifikasi &amp; Pengambilan di Kantor Desa):
                                        </div>
                                        <ul class="small text-muted-gov mb-0 ps-3" id="esurat-ringkasan-fisik-list"></ul>
                                    </div>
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

                                <div class="col-12 pt-1">
                                    <button type="submit" class="btn btn-gov-primary">Kirim Permohonan Surat</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <aside class="esurat-split-aside reveal">
                    <div class="layanan-sidebar-block" id="esurat-syarat-sidebar" aria-live="polite">
                        <span class="home-eyebrow">Panel Syarat Berkas</span>
                        <h3 class="h5 font-editorial text-navy mb-2" id="esurat-syarat-sidebar-title">Persyaratan Dokumen</h3>
                        <p class="small text-muted-gov mb-0" id="esurat-syarat-sidebar-empty">
                            Pilih jenis surat pada formulir di samping untuk melihat daftar berkas yang perlu diunggah secara digital dan berkas fisik yang wajib dibawa ke Kantor Desa.
                        </p>
                        <div class="d-none" id="esurat-syarat-sidebar-detail">
                            <p class="small text-muted-gov mb-3" id="esurat-syarat-sidebar-desc"></p>
                            <div class="mb-3">
                                <div class="small fw-semibold text-navy mb-1">Berkas Diunggah Digital (JPG/PNG/PDF, maks. 2 MB):</div>
                                <ul class="small text-muted-gov mb-0 ps-3" id="esurat-syarat-upload-list"></ul>
                            </div>
                            <div class="mb-2">
                                <div class="small fw-semibold text-navy mb-1">Berkas Dibawa Fisik ke Kantor Desa:</div>
                                <ul class="small text-muted-gov mb-0 ps-3" id="esurat-syarat-fisik-list"></ul>
                            </div>
                            <p class="small text-navy fw-semibold mt-3 mb-0 p-2 rounded-2 bg-light border d-none" id="esurat-syarat-sidebar-catatan"></p>
                        </div>
                    </div>

                    <div class="layanan-sidebar-block">
                        <span class="home-eyebrow">Alur Pelayanan</span>
                        <h3 class="h5 font-editorial text-navy mb-3">Alur Pengajuan E-Surat (4 Langkah)</h3>
                        <ol class="home-service-steps mb-0">
                            <li>
                                <strong>Isi Form dan Pilih Jenis Surat</strong>
                                <span>Pilih kategori serta jenis surat yang dibutuhkan, lengkapi data pemohon, dan unggah berkas persyaratan.</span>
                            </li>
                            <li>
                                <strong>Kirim Pengajuan Digital</strong>
                                <span>Kirim permohonan untuk mendapatkan kode referensi resmi sebagai bukti pendaftaran.</span>
                            </li>
                            <li>
                                <strong>Verifikasi Berkas dan Pencetakan</strong>
                                <span>Perangkat desa memverifikasi kelengkapan berkas, memproses, dan mencetak surat resmi.</span>
                            </li>
                            <li>
                                <strong>Pengambilan Surat Fisik</strong>
                                <span>Datang ke Kantor Desa Sukomulyo dengan membawa berkas asli (KTP, KK, dan dokumen pendukung) serta kode referensi.</span>
                            </li>
                        </ol>
                    </div>

                    <div class="layanan-sidebar-block">
                        <span class="home-eyebrow">Pelayanan Tatap Muka</span>
                        <h3 class="h5 font-editorial text-navy mb-2">Kantor Pemerintah Desa Sukomulyo</h3>
                        <p class="text-muted-gov mb-3">
                            Layanan administrasi terpadu dilayani di Kantor Kepala Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara.
                        </p>
                        <a href="{{ route('profil.index') }}#struktur-pemerintahan" class="home-text-link">
                            <span>Lihat Perangkat Pelayanan Desa</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    <section id="daftar-persyaratan" class="home-section home-section--soft" aria-labelledby="syarat-title">
        <div class="container">
            <x-section-header
                eyebrow="Panduan Berkas"
                title="Jenis Surat & Kelengkapan Persyaratan"
                id="syarat-title"
                desc="Daftar lengkap 24 jenis surat dikelompokkan dalam 5 kategori. Siapkan dokumen pendukung berikut sebelum mengajukan permohonan." />

            <div class="mb-4">
                <a href="#form-esurat" class="btn btn-gov-outline btn-sm">
                    &larr; Kembali ke Formulir (Data Isian Tetap Tersimpan)
                </a>
            </div>

            @foreach ($jenisSuratPerKategori as $kodeKategori => $grup)
                @if (count($grup['items']) > 0)
                    <div class="mb-5" id="kategori-{{ $kodeKategori }}">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pb-2 mb-3 hairline-bottom">
                            <h3 class="h5 font-editorial text-navy mb-0">Kategori: {{ $grup['label'] }}</h3>
                            <span class="badge-status badge-status--info">{{ count($grup['items']) }} Jenis Surat</span>
                        </div>
                        <div class="syarat-grid">
                            @foreach ($grup['items'] as $surat)
                                <article class="syarat-item reveal">
                                    <h4 class="syarat-item-title">{{ $surat['nama'] }}</h4>
                                    <p class="text-muted-gov mb-0">{{ $surat['deskripsi'] }}</p>
                                    <ul class="syarat-pills">
                                        @foreach ($surat['syarat'] as $syarat)
                                            <li>{{ $syarat }}</li>
                                        @endforeach
                                    </ul>
                                </article>
                            @endforeach
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    </section>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const definisiSurat = @json($jenisSuratList);
    const oldData = @json(old('data_tambahan', []));
    const errorBag = @json($errors->toArray());

    const selectJenis = document.getElementById('jenis_surat');
    const syaratPanel = document.getElementById('esurat-syarat-panel');
    const syaratList = document.getElementById('esurat-syarat-list');
    const catatanFormEl = document.getElementById('esurat-catatan-form');
    const sidebarTitle = document.getElementById('esurat-syarat-sidebar-title');
    const sidebarEmpty = document.getElementById('esurat-syarat-sidebar-empty');
    const sidebarDetail = document.getElementById('esurat-syarat-sidebar-detail');
    const sidebarDesc = document.getElementById('esurat-syarat-sidebar-desc');
    const sidebarUploadList = document.getElementById('esurat-syarat-upload-list');
    const sidebarFisikList = document.getElementById('esurat-syarat-fisik-list');
    const sidebarCatatan = document.getElementById('esurat-syarat-sidebar-catatan');
    const ringkasanFisikWrap = document.getElementById('esurat-ringkasan-fisik');
    const ringkasanFisikList = document.getElementById('esurat-ringkasan-fisik-list');
    const dynamicWrap = document.getElementById('esurat-dynamic-wrap');
    const dynamicFields = document.getElementById('esurat-dynamic-fields');
    const dynamicFilesWrap = document.getElementById('esurat-dynamic-files-wrap');
    const dynamicFiles = document.getElementById('esurat-dynamic-files');

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function renderDinamis() {
        const slug = selectJenis ? selectJenis.value : '';
        const def = definisiSurat[slug] || null;

        syaratList.innerHTML = '';
        dynamicFields.innerHTML = '';
        if (dynamicFiles) {
            dynamicFiles.innerHTML = '';
        }
        if (sidebarUploadList) {
            sidebarUploadList.innerHTML = '';
        }
        if (sidebarFisikList) {
            sidebarFisikList.innerHTML = '';
        }
        if (ringkasanFisikList) {
            ringkasanFisikList.innerHTML = '';
        }

        if (!def) {
            syaratPanel.classList.add('d-none');
            dynamicWrap.classList.add('d-none');
            if (dynamicFilesWrap) {
                dynamicFilesWrap.classList.add('d-none');
            }
            if (ringkasanFisikWrap) {
                ringkasanFisikWrap.classList.add('d-none');
            }
            if (sidebarTitle) {
                sidebarTitle.textContent = 'Persyaratan Dokumen';
            }
            if (sidebarEmpty) {
                sidebarEmpty.classList.remove('d-none');
            }
            if (sidebarDetail) {
                sidebarDetail.classList.add('d-none');
            }
            return;
        }

        const berkasList = def.syarat_berkas || [];
        const syaratItems = berkasList.map(function (b) {
            return b.label + (b.wajib ? ' (Wajib diunggah)' : ' (Opsional)');
        });
        if (syaratItems.length > 0) {
            syaratItems.forEach(function (teks) {
                const li = document.createElement('li');
                li.textContent = teks;
                syaratList.appendChild(li);
            });
            syaratPanel.classList.remove('d-none');
        } else {
            syaratPanel.classList.add('d-none');
        }

        if (catatanFormEl) {
            if (def.catatan_form) {
                catatanFormEl.textContent = def.catatan_form;
                catatanFormEl.classList.remove('d-none');
            } else {
                catatanFormEl.textContent = '';
                catatanFormEl.classList.add('d-none');
            }
        }

        // Update Panel Syarat Berkas di samping form
        if (sidebarTitle && sidebarEmpty && sidebarDetail) {
            sidebarTitle.textContent = def.nama || 'Persyaratan Dokumen';
            if (sidebarDesc) {
                sidebarDesc.textContent = def.deskripsi || '';
            }
            if (sidebarUploadList) {
                syaratItems.forEach(function (teks) {
                    const li = document.createElement('li');
                    li.textContent = teks;
                    sidebarUploadList.appendChild(li);
                });
            }
            if (sidebarFisikList) {
                const fisikItems = (def.syarat && def.syarat.length > 0)
                    ? def.syarat
                    : ['KTP asli pemohon', 'Kartu Keluarga (KK) asli'];
                fisikItems.forEach(function (teks) {
                    const li = document.createElement('li');
                    li.textContent = teks;
                    sidebarFisikList.appendChild(li);
                });
                if (ringkasanFisikWrap && ringkasanFisikList) {
                    fisikItems.forEach(function (teks) {
                        const li = document.createElement('li');
                        li.textContent = teks;
                        ringkasanFisikList.appendChild(li);
                    });
                    ringkasanFisikWrap.classList.remove('d-none');
                }
            }
            if (sidebarCatatan) {
                if (def.catatan_form) {
                    sidebarCatatan.textContent = def.catatan_form;
                    sidebarCatatan.classList.remove('d-none');
                } else {
                    sidebarCatatan.textContent = '';
                    sidebarCatatan.classList.add('d-none');
                }
            }
            sidebarEmpty.classList.add('d-none');
            sidebarDetail.classList.remove('d-none');
        }

        // Render input unggah berkas tambahan selain KTP & KK
        const extraFiles = berkasList.filter(function (b) {
            return b.kode !== 'ktp' && b.kode !== 'kk';
        });
        if (dynamicFiles && dynamicFilesWrap) {
            if (extraFiles.length > 0) {
                extraFiles.forEach(function (b) {
                    const col = document.createElement('div');
                    col.className = 'col-md-6';
                    const errMsg = errorBag[b.kode] ? errorBag[b.kode][0] : '';
                    const reqStar = b.wajib ? ' <span class="text-danger">*</span>' : '';
                    const reqAttr = b.wajib ? ' required' : '';
                    const invalidClass = errMsg ? ' is-invalid' : '';

                    col.innerHTML =
                        '<label for="berkas_' + escapeHtml(b.kode) + '" class="form-label fw-semibold small text-navy">Unggah ' + escapeHtml(b.label) + reqStar + '</label>' +
                        '<input type="file" id="berkas_' + escapeHtml(b.kode) + '" name="' + escapeHtml(b.kode) + '" accept=".jpg,.jpeg,.png,.pdf" class="form-control' + invalidClass + '"' + reqAttr + '>' +
                        '<div class="form-text">Format JPG, JPEG, PNG, atau PDF. Maksimal 2 MB. Disimpan secara privat.</div>' +
                        (errMsg ? '<div class="invalid-feedback">' + escapeHtml(errMsg) + '</div>' : '');

                    dynamicFiles.appendChild(col);
                });
                dynamicFilesWrap.classList.remove('d-none');
            } else {
                dynamicFilesWrap.classList.add('d-none');
            }
        }

        const fields = def.fields || [];
        if (fields.length > 0) {
            fields.forEach(function (f) {
                const col = document.createElement('div');
                col.className = f.tipe === 'textarea' ? 'col-12' : 'col-md-6';

                const fieldName = 'data_tambahan[' + f.nama + ']';
                const errKey = 'data_tambahan.' + f.nama;
                const errMsg = errorBag[errKey] ? errorBag[errKey][0] : '';
                const val = oldData && oldData[f.nama] !== undefined ? oldData[f.nama] : '';
                const reqStar = f.wajib ? ' <span class="text-danger">*</span>' : '';
                const reqAttr = f.wajib ? ' required' : '';
                const invalidClass = errMsg ? ' is-invalid' : '';

                let inputHtml = '';
                if (f.tipe === 'select') {
                    const opts = (f.opsi || []).map(function (o) {
                        const sel = String(val) === String(o) ? ' selected' : '';
                        return '<option value="' + escapeHtml(o) + '"' + sel + '>' + escapeHtml(o) + '</option>';
                    }).join('');
                    inputHtml = '<select id="dt_' + escapeHtml(f.nama) + '" name="' + escapeHtml(fieldName) + '" class="form-select' + invalidClass + '"' + reqAttr + '>' +
                        '<option value="">-- Pilih ' + escapeHtml(f.label) + ' --</option>' + opts + '</select>';
                } else if (f.tipe === 'textarea') {
                    inputHtml = '<textarea id="dt_' + escapeHtml(f.nama) + '" name="' + escapeHtml(fieldName) + '" rows="2" class="form-control' + invalidClass + '" placeholder="' + escapeHtml(f.placeholder || '') + '"' + reqAttr + '>' + escapeHtml(val) + '</textarea>';
                } else {
                    const typeAttr = f.tipe === 'number' ? 'number' : 'text';
                    inputHtml = '<input type="' + typeAttr + '" id="dt_' + escapeHtml(f.nama) + '" name="' + escapeHtml(fieldName) + '" value="' + escapeHtml(val) + '" class="form-control' + invalidClass + '" placeholder="' + escapeHtml(f.placeholder || '') + '"' + reqAttr + '>';
                }

                col.innerHTML =
                    '<label for="dt_' + escapeHtml(f.nama) + '" class="form-label fw-semibold small text-navy">' + escapeHtml(f.label) + reqStar + '</label>' +
                    inputHtml +
                    (errMsg ? '<div class="invalid-feedback">' + escapeHtml(errMsg) + '</div>' : '');

                dynamicFields.appendChild(col);
            });
            dynamicWrap.classList.remove('d-none');
        } else {
            dynamicWrap.classList.add('d-none');
        }
    }

    if (selectJenis) {
        selectJenis.addEventListener('change', renderDinamis);
        renderDinamis();
    }
});
</script>
@endpush

@endsection
