@extends('layouts.admin')

@section('title', 'Login Administrator')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="desa-service-card">
                    <span class="desa-info-card-kicker">Akses Terbatas</span>
                    <h1 class="h4 font-editorial text-navy mb-2">Login Administrator Desa</h1>
                    <p class="small text-muted-gov mb-4">
                        Masuk menggunakan akun administrator resmi untuk mengelola permohonan E-Surat dan pengaduan E-Lapor.
                    </p>

                    @if ($errors->any())
                        <div class="alert alert-danger small" role="alert">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form action="{{ route('admin.login.attempt') }}" method="POST" novalidate>
                        @csrf
                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold small text-navy">Email Administrator</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus autocomplete="username">
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label fw-semibold small text-navy">Kata Sandi</label>
                            <input type="password" id="password" name="password" class="form-control" required autocomplete="current-password">
                        </div>

                        <button type="submit" class="btn btn-gov-primary w-100">Masuk ke Dashboard</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
