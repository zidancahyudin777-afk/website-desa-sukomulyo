<div class="desa-info-card">
    <div class="mb-3">
        <label for="name" class="form-label fw-semibold small text-navy">Nama Lengkap <span class="text-danger">*</span></label>
        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name', $adminUser->name) }}"
            class="form-control @error('name') is-invalid @enderror"
            required
            maxlength="100">
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="email" class="form-label fw-semibold small text-navy">Email <span class="text-danger">*</span></label>
        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email', $adminUser->email) }}"
            class="form-control @error('email') is-invalid @enderror"
            required>
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    @if (! $adminUser->exists)
        <div class="mb-3">
            <label for="password" class="form-label fw-semibold small text-navy">Password <span class="text-danger">*</span></label>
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

        <div class="mb-0">
            <label for="password_confirmation" class="form-label fw-semibold small text-navy">Konfirmasi Password <span class="text-danger">*</span></label>
            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                class="form-control"
                required
                minlength="8"
                autocomplete="new-password">
        </div>
    @endif
</div>

<div class="d-flex flex-wrap gap-2 mt-4">
    <button type="submit" class="btn btn-gov-primary">Simpan Admin</button>
    <a href="{{ route('admin.admins.index') }}" class="btn btn-gov-outline">Kembali</a>
</div>
