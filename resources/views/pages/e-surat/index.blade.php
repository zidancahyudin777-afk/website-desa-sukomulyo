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
                <a href="{{ route('layanan.status-permohonan') }}" class="konten-filter-chip">Cek Status Permohonan</a>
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
                            "Halo Admin Desa Sukomulyo, saya telah mengajukan permohonan E-Surat.\n" .
                            "Kode Referensi: {$sukses['kode']}\n" .
                            "Jenis Surat: {$sukses['jenis_surat']}\n" .
                            "Lacak status: {$urlLacakSurat}"
                        )
                        : null;
                @endphp
                <div class="alert alert-success border rounded-2 p-4 mb-4" role="status">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                        <strong class="text-navy">Permohonan Surat Berhasil Dicatat</strong>
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <span class="badge-status badge-status--info">Kode Referensi: {{ $sukses['kode'] }}</span>
                            <x-copy-code-button
                                :code="$sukses['kode']"
                                aria-label="Salin kode referensi {{ $sukses['kode'] }}" />
                        </div>
                    </div>
                    <p class="small mb-1">
                        Jenis Surat: <strong>{{ $sukses['jenis_surat'] }}</strong> &bull; Pemohon: <strong>{{ $sukses['nama_lengkap'] }}</strong> ({{ $sukses['dusun'] }})
                    </p>
                    <p class="small text-muted-gov mb-3">
                        Waktu pengajuan: {{ $sukses['waktu'] }}. Simpan kode referensi di atas dan lanjutkan verifikasi berkas fisik di Kantor Desa Sukomulyo.
                    </p>
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <a href="{{ $urlLacakSurat }}" class="btn btn-gov-primary btn-sm">
                            Cek Status Permohonan &rarr;
                        </a>
                        @if ($waUrlSurat)
                            <a href="{{ $waUrlSurat }}" target="_blank" rel="noopener" class="btn btn-success btn-sm">
                                Konfirmasi via WhatsApp
                            </a>
                        @endif
                    </div>
                </div>
            @endif

            <div class="row g-4 g-lg-5 align-items-start">
                <div class="col-lg-7 reveal">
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
                                        @foreach ($jenisSuratList as $kode => $item)
                                            <option value="{{ $kode }}" @selected(old('jenis_surat') === $kode)>{{ $item['nama'] }}</option>
                                        @endforeach
                                    </select>
                                    @error('jenis_surat')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Panel Syarat Berkas Dinamis --}}
                                <div class="col-12 d-none" id="esurat-syarat-panel">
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

                <aside class="col-lg-5 reveal">
                    <div class="layanan-sidebar-block">
                        <span class="home-eyebrow">Alur Pelayanan</span>
                        <h3 class="h5 font-editorial text-navy mb-3">Tahapan Pengajuan E-Surat</h3>
                        <ol class="home-service-steps mb-0">
                            <li>
                                <strong>Pilih Jenis Surat</strong>
                                <span>Tentukan jenis surat pengantar atau keterangan yang dibutuhkan.</span>
                            </li>
                            <li>
                                <strong>Lengkapi Data Pemohon</strong>
                                <span>Pastikan NIK, nomor telepon aktif, dan alamat dusun sesuai KTP/KK.</span>
                            </li>
                            <li>
                                <strong>Verifikasi Berkas di Kantor Desa</strong>
                                <span>Tunjukkan kode referensi serta dokumen KTP/KK asli kepada Kasi Pelayanan.</span>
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
                desc="Siapkan dokumen pendukung berikut sebelum mengajukan permohonan surat." />

            <div class="syarat-grid">
                @foreach ($jenisSuratList as $i => $surat)
                    <article class="syarat-item reveal" style="transition-delay: {{ min($i, 5) * 50 }}ms">
                        <h3 class="syarat-item-title">{{ $surat['nama'] }}</h3>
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

        if (!def) {
            syaratPanel.classList.add('d-none');
            dynamicWrap.classList.add('d-none');
            if (dynamicFilesWrap) {
                dynamicFilesWrap.classList.add('d-none');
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
