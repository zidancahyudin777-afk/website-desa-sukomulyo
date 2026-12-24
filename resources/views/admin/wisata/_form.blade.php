<div class="layanan-form-panel admin-form-wrap">
    <div class="row g-4">
        <div class="col-md-8">
            <label for="nama" class="form-label fw-semibold small text-navy">Nama Destinasi Wisata <span class="text-danger">*</span></label>
            <input
                type="text"
                id="nama"
                name="nama"
                value="{{ old('nama', $wisata->nama) }}"
                class="form-control @error('nama') is-invalid @enderror"
                required
                maxlength="180">
            @error('nama')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-4">
            <label for="kategori" class="form-label fw-semibold small text-navy">Kategori <span class="text-danger">*</span></label>
            <select id="kategori" name="kategori" class="form-select @error('kategori') is-invalid @enderror" required>
                @foreach ($kategoriList as $kat)
                    <option value="{{ $kat }}" @selected(old('kategori', $wisata->kategori) === $kat)>{{ $kat }}</option>
                @endforeach
            </select>
            @error('kategori')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-12">
            <label for="alamat" class="form-label fw-semibold small text-navy">Lokasi / Alamat</label>
            <input
                type="text"
                id="alamat"
                name="alamat"
                value="{{ old('alamat', $wisata->alamat) }}"
                class="form-control @error('alamat') is-invalid @enderror"
                maxlength="255">
            @error('alamat')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label for="jam_operasional" class="form-label fw-semibold small text-navy">Jam Operasional</label>
            <input
                type="text"
                id="jam_operasional"
                name="jam_operasional"
                value="{{ old('jam_operasional', $wisata->jam_operasional) }}"
                class="form-control @error('jam_operasional') is-invalid @enderror"
                maxlength="120">
            @error('jam_operasional')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label for="harga_tiket" class="form-label fw-semibold small text-navy">Harga Tiket</label>
            <input
                type="text"
                id="harga_tiket"
                name="harga_tiket"
                value="{{ old('harga_tiket', $wisata->harga_tiket) }}"
                class="form-control @error('harga_tiket') is-invalid @enderror"
                maxlength="120">
            @error('harga_tiket')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-12">
            <label for="deskripsi" class="form-label fw-semibold small text-navy">Deskripsi Destinasi <span class="text-danger">*</span></label>
            <textarea
                id="deskripsi"
                name="deskripsi"
                rows="5"
                required
                class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $wisata->deskripsi) }}</textarea>
            @error('deskripsi')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-12">
            <div class="form-check">
                <input
                    type="checkbox"
                    id="is_published"
                    name="is_published"
                    value="1"
                    class="form-check-input"
                    @checked(old('is_published', $wisata->is_published))>
                <label for="is_published" class="form-check-label small fw-semibold text-navy">Terbitkan di halaman publik</label>
            </div>
        </div>

        <div class="col-12">
            <label for="gambar" class="form-label fw-semibold small text-navy">Foto Destinasi</label>
            <input
                type="file"
                id="gambar"
                name="gambar"
                accept="image/jpeg,image/png,image/webp"
                class="form-control @error('gambar') is-invalid @enderror">
            @error('gambar')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <div class="form-text">Format JPG, JPEG, PNG, atau WEBP (maksimal 2 MB).</div>

            <div class="mt-3 {{ $wisata->exists ? '' : 'd-none' }}" id="gambarPreviewWrap">
                <img
                    id="gambarPreview"
                    src="{{ $wisata->exists ? $wisata->gambar : '' }}"
                    alt="Pratinjau foto destinasi wisata"
                    class="admin-upload-preview">
            </div>
        </div>

        <div class="col-12 pt-2 border-top d-flex flex-wrap gap-2">
            <button type="submit" class="btn btn-gov-primary">Simpan Destinasi</button>
            <a href="{{ route('admin.wisata.index') }}" class="btn btn-gov-outline">Kembali</a>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var input = document.getElementById('gambar');
        var preview = document.getElementById('gambarPreview');
        var wrap = document.getElementById('gambarPreviewWrap');
        if (!input || !preview || !wrap) return;
        input.addEventListener('change', function () {
            var file = input.files && input.files[0];
            if (!file) return;
            var reader = new FileReader();
            reader.onload = function (e) {
                preview.src = e.target.result;
                wrap.classList.remove('d-none');
            };
            reader.readAsDataURL(file);
        });
    });
</script>
