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

                    @if (session('warga_error'))
                        <div class="alert alert-danger small border rounded-2 mb-3" role="alert">
                            {{ session('warga_error') }}
                        </div>
                    @endif

                    @if (! empty($googleEnabled))
                        <div class="mb-4">
                            <a href="{{ route('warga.auth.google.redirect') }}" class="btn btn-outline-dark w-100 d-inline-flex align-items-center justify-content-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 48 48" aria-hidden="true">
                                    <path fill="#FFC107" d="M43.611 20.083H42V20H24v8h11.303c-1.649 4.657-6.08 8-11.303 8-6.627 0-12-5.373-12-12s5.373-12 12-12c3.059 0 5.842 1.154 7.961 3.039l5.657-5.657C34.046 6.053 29.268 4 24 4 12.955 4 4 12.955 4 24s8.955 20 20 20 20-8.955 20-20c0-1.341-.138-2.65-.389-3.917z"/>
                                    <path fill="#FF3D00" d="m6.306 14.691 6.571 4.819C14.655 15.108 18.961 12 24 12c3.059 0 5.842 1.154 7.961 3.039l5.657-5.657C34.046 6.053 29.268 4 24 4 16.318 4 9.656 8.337 6.306 14.691z"/>
                                    <path fill="#4CAF50" d="M24 44c5.166 0 9.86-1.977 13.409-5.192l-6.19-5.238A11.91 11.91 0 0 1 24 36c-5.202 0-9.619-3.317-11.283-7.946l-6.522 5.025C9.505 39.556 16.227 44 24 44z"/>
                                    <path fill="#1976D2" d="M43.611 20.083H42V20H24v8h11.303a12.04 12.04 0 0 1-4.087 5.571l.003-.002 6.19 5.238C36.971 39.205 44 34 44 24c0-1.341-.138-2.65-.389-3.917z"/>
                                </svg>
                                <span>Masuk dengan Google</span>
                            </a>
                            <div class="text-center small text-muted-gov mt-3">atau daftar dengan email dan kata sandi</div>
                        </div>
                    @endif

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
