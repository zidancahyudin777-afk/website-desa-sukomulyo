@extends('layouts.admin')

@section('title', 'Reset Password Administrator')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="mb-4">
                    <span class="editorial-eyebrow">Pengaturan Akses</span>
                    <h1 class="editorial-title mb-0">Reset Password: {{ $adminUser->name }}</h1>
                </div>

                <div class="desa-info-card">
                    <form action="{{ route('admin.admins.reset-password.update', $adminUser) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold small text-navy">Password Baru <span class="text-danger">*</span></label>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                required
                                minlength="8"
                                autocomplete="new-password">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Minimal 8 karakter.</div>
                        </div>

                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label fw-semibold small text-navy">Konfirmasi Password Baru <span class="text-danger">*</span></label>
                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                class="form-control"
                                required
                                minlength="8"
                                autocomplete="new-password">
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            <button type="submit" class="btn btn-gov-primary">Simpan Password Baru</button>
                            <a href="{{ route('admin.admins.index') }}" class="btn btn-gov-outline">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
