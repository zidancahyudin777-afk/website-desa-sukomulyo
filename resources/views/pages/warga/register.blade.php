@extends('layouts.app')

@section('title', 'Daftar Akun Warga')
@section('meta_description', 'Pendaftaran akun warga Desa Sukomulyo untuk memantau riwayat pengajuan E-Surat dan laporan E-Lapor.')

@section('content')

    <x-page-header
        title="Daftar Akun Warga"
        lead="Buat akun warga untuk memantau seluruh riwayat pengajuan E-Surat dan laporan E-Lapor Anda dalam satu halaman."
        :breadcrumbs="[['label' => 'Akun Warga'], ['label' => 'Daftar']]"
    />

    <section class="home-section" aria-labelledby="warga-register-title">
        <div class="container">
            <div class="tracking-wrap">
                <div class="layanan-form-panel reveal">
                    <span class="home-eyebrow">Registrasi Warga</span>
                    <h2 id="warga-register-title" class="h4 font-editorial text-navy mb-3">Buat Akun Baru</h2>
                    <p class="small text-muted-gov mb-4">
                        Pengajuan E-Surat dan E-Lapor tetap dapat dilakukan tanpa akun. Akun warga bersifat opsional untuk menyimpan riwayat pengajuan Anda.
                    </p>

                    <form action="{{ route('warga.register.store') }}" method="POST" novalidate>
                        @csrf
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="name" class="form-label fw-semibold small text-navy">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="Sesuai KTP" required autofocus>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="email" class="form-label fw-semibold small text-navy">Alamat Email <span class="text-danger">*</span></label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="nama@email.com" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="password" class="form-label fw-semibold small text-navy">Kata Sandi <span class="text-danger">*</span></label>
                                <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Minimal 8 karakter" required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="password_confirmation" class="form-label fw-semibold small text-navy">Konfirmasi Kata Sandi <span class="text-danger">*</span></label>
                                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Ulangi kata sandi" required>
                            </div>

                            <div class="col-12 pt-2 d-flex flex-wrap align-items-center justify-content-between gap-3">
                                <button type="submit" class="btn btn-gov-primary">Daftar Sekarang</button>
                                <span class="small text-muted-gov">
                                    Sudah punya akun?
                                    <a href="{{ route('warga.login') }}" class="text-primary fw-semibold">Masuk di sini</a>
                                </span>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

@endsection
