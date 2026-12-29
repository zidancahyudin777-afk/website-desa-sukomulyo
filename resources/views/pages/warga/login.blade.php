@extends('layouts.app')

@section('title', 'Masuk Akun Warga')
@section('meta_description', 'Masuk ke akun warga Desa Sukomulyo untuk melihat riwayat pengajuan E-Surat dan laporan E-Lapor.')

@section('content')

    <x-page-header
        title="Masuk Akun Warga"
        lead="Masuk untuk melihat riwayat pengajuan E-Surat dan laporan E-Lapor yang tercatat pada akun Anda."
        :breadcrumbs="[['label' => 'Akun Warga'], ['label' => 'Masuk']]"
    />

    <section class="home-section" aria-labelledby="warga-login-title">
        <div class="container">
            <div class="tracking-wrap">
                <div class="layanan-form-panel reveal">
                    <span class="home-eyebrow">Portal Warga</span>
                    <h2 id="warga-login-title" class="h4 font-editorial text-navy mb-3">Masuk ke Akun Anda</h2>

                    <form action="{{ route('warga.login.attempt') }}" method="POST" novalidate>
                        @csrf
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="email" class="form-label fw-semibold small text-navy">Alamat Email <span class="text-danger">*</span></label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="nama@email.com" required autofocus>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="password" class="form-label fw-semibold small text-navy">Kata Sandi <span class="text-danger">*</span></label>
                                <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Masukkan kata sandi" required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1">
                                    <label class="form-check-label small text-muted-gov" for="remember">
                                        Tetap masuk di perangkat ini
                                    </label>
                                </div>
                            </div>

                            <div class="col-12 pt-2 d-flex flex-wrap align-items-center justify-content-between gap-3">
                                <button type="submit" class="btn btn-gov-primary">Masuk</button>
                                <span class="small text-muted-gov">
                                    Belum punya akun?
                                    <a href="{{ route('warga.register') }}" class="text-primary fw-semibold">Daftar akun warga</a>
                                </span>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

@endsection
