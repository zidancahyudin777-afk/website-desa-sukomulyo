<div class="layanan-form-panel admin-form-wrap">
    <div class="row g-4">
        <div class="col-12">
            <label for="judul" class="form-label fw-semibold small text-navy">Judul Dokumentasi <span class="text-danger">*</span></label>
            <input
                type="text"
                id="judul"
                name="judul"
                value="{{ old('judul', $galeri->judul) }}"
                class="form-control @error('judul') is-invalid @enderror"
                required
                maxlength="180">
            @error('judul')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-8">
            <label for="kategori" class="form-label fw-semibold small text-navy">Kategori <span class="text-danger">*</span></label>
            <select id="kategori" name="kategori" class="form-select @error('kategori') is-invalid @enderror" required>
                @foreach ($kategoriList as $kat)
                    <option value="{{ $kat }}" @selected(old('kategori', $galeri->kategori) === $kat)>{{ $kat }}</option>
                @endforeach
            </select>
            @error('kategori')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-4">
            <label for="urutan" class="form-label fw-semibold small text-navy">Urutan Tampil</label>
            <input
                type="number"
                id="urutan"
                name="urutan"
                min="0"
                max="9999"
                value="{{ old('urutan', $galeri->urutan ?? 0) }}"
                class="form-control @error('urutan') is-invalid @enderror">
            @error('urutan')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-12">
            <label for="deskripsi" class="form-label fw-semibold small text-navy">Keterangan Dokumentasi</label>
            <textarea
                id="deskripsi"
                name="deskripsi"
                rows="4"
                maxlength="500"
                class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $galeri->deskripsi) }}</textarea>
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
                    @checked(old('is_published', $galeri->is_published))>
                <label for="is_published" class="form-check-label small fw-semibold text-navy">Terbitkan di halaman publik</label>
            </div>
        </div>

        <div class="col-12">
            <label for="gambar" class="form-label fw-semibold small text-navy">Foto Dokumentasi</label>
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

            <div class="mt-3 {{ $galeri->exists ? '' : 'd-none' }}" id="gambarPreviewWrap">
                <img
                    id="gambarPreview"
                    src="{{ $galeri->exists ? $galeri->gambar : '' }}"
                    alt="Pratinjau foto dokumentasi"
                    class="admin-upload-preview">
            </div>
        </div>

        <div class="col-12 pt-2 border-top d-flex flex-wrap gap-2">
            <button type="submit" class="btn btn-gov-primary">Simpan Dokumentasi</button>
            <a href="{{ route('admin.galeri.index') }}" class="btn btn-gov-outline">Kembali</a>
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
