<div class="layanan-form-panel admin-form-wrap">
    <div class="row g-4">
        <div class="col-12">
            <label for="judul" class="form-label fw-semibold small text-navy">Judul Berita / Pengumuman <span class="text-danger">*</span></label>
            <input
                type="text"
                id="judul"
                name="judul"
                value="{{ old('judul', $berita->judul) }}"
                class="form-control @error('judul') is-invalid @enderror"
                required
                maxlength="180">
            @error('judul')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label for="kategori" class="form-label fw-semibold small text-navy">Kategori <span class="text-danger">*</span></label>
            <select id="kategori" name="kategori" class="form-select @error('kategori') is-invalid @enderror" required>
                @foreach ($kategoriList as $kat)
                    <option value="{{ $kat }}" @selected(old('kategori', $berita->kategori) === $kat)>{{ $kat }}</option>
                @endforeach
            </select>
            @error('kategori')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label for="published_at" class="form-label fw-semibold small text-navy">Tanggal Publikasi</label>
            <input
                type="datetime-local"
                id="published_at"
                name="published_at"
                value="{{ old('published_at', $berita->published_at?->format('Y-m-d\TH:i')) }}"
                class="form-control @error('published_at') is-invalid @enderror">
            @error('published_at')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <div class="form-text">Kosongkan untuk otomatis memakai waktu saat diterbitkan.</div>
        </div>

        <div class="col-12">
            <label for="excerpt" class="form-label fw-semibold small text-navy">Ringkasan Singkat</label>
            <textarea
                id="excerpt"
                name="excerpt"
                rows="3"
                maxlength="500"
                class="form-control @error('excerpt') is-invalid @enderror">{{ old('excerpt', $berita->excerpt) }}</textarea>
            @error('excerpt')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <div class="form-text">Maksimal 500 karakter. Ditampilkan pada kartu daftar berita.</div>
        </div>

        <div class="col-12">
            <label for="konten" class="form-label fw-semibold small text-navy">Isi Berita / Pengumuman <span class="text-danger">*</span></label>
            <textarea
                id="konten"
                name="konten"
                rows="9"
                required
                class="form-control @error('konten') is-invalid @enderror">{{ old('konten', $berita->konten) }}</textarea>
            @error('konten')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <div class="form-text">Pisahkan paragraf dengan satu baris kosong.</div>
        </div>

        <div class="col-12 d-flex flex-wrap gap-4">
            <div class="form-check">
                <input
                    type="checkbox"
                    id="is_published"
                    name="is_published"
                    value="1"
                    class="form-check-input"
                    @checked(old('is_published', $berita->is_published))>
                <label for="is_published" class="form-check-label small fw-semibold text-navy">Terbitkan di halaman publik</label>
            </div>

            <div class="form-check">
                <input
                    type="checkbox"
                    id="is_utama"
                    name="is_utama"
                    value="1"
                    class="form-check-input"
                    @checked(old('is_utama', $berita->is_utama))>
                <label for="is_utama" class="form-check-label small fw-semibold text-navy">Jadikan Sorotan Utama</label>
            </div>
        </div>

        <div class="col-12">
            <label for="gambar" class="form-label fw-semibold small text-navy">Gambar Utama</label>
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

            <div class="mt-3 {{ $berita->exists ? '' : 'd-none' }}" id="gambarPreviewWrap">
                <img
                    id="gambarPreview"
                    src="{{ $berita->exists ? $berita->gambar : '' }}"
                    alt="Pratinjau gambar berita"
                    class="admin-upload-preview">
            </div>
        </div>

        <div class="col-12 pt-2 border-top d-flex flex-wrap gap-2">
            <button type="submit" class="btn btn-gov-primary">Simpan Berita</button>
            <a href="{{ route('admin.berita.index') }}" class="btn btn-gov-outline">Kembali</a>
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
