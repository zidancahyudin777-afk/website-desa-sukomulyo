<div class="layanan-form-panel admin-form-wrap">
    <div class="row g-4">
        <div class="col-md-8">
            <label for="judul" class="form-label fw-semibold small text-navy">Judul Karya / Inovasi <span class="text-danger">*</span></label>
            <input
                type="text"
                id="judul"
                name="judul"
                value="{{ old('judul', $karya->judul) }}"
                class="form-control @error('judul') is-invalid @enderror"
                required
                maxlength="180">
            @error('judul')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-4">
            <label for="kategori" class="form-label fw-semibold small text-navy">Kategori <span class="text-danger">*</span></label>
            <select id="kategori" name="kategori" class="form-select @error('kategori') is-invalid @enderror" required>
                @foreach ($kategoriList as $kat)
                    <option value="{{ $kat }}" @selected(old('kategori', $karya->kategori) === $kat)>{{ $kat }}</option>
                @endforeach
            </select>
            @error('kategori')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-8">
            <label for="pembuat" class="form-label fw-semibold small text-navy">Pembuat / Kreator</label>
            <input
                type="text"
                id="pembuat"
                name="pembuat"
                value="{{ old('pembuat', $karya->pembuat) }}"
                class="form-control @error('pembuat') is-invalid @enderror"
                maxlength="120">
            @error('pembuat')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-4">
            <label for="tahun" class="form-label fw-semibold small text-navy">Tahun</label>
            <input
                type="text"
                id="tahun"
                name="tahun"
                value="{{ old('tahun', $karya->tahun) }}"
                class="form-control @error('tahun') is-invalid @enderror"
                maxlength="10">
            @error('tahun')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-12">
            <label for="deskripsi" class="form-label fw-semibold small text-navy">Deskripsi Karya <span class="text-danger">*</span></label>
            <textarea
                id="deskripsi"
                name="deskripsi"
                rows="5"
                required
                class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $karya->deskripsi) }}</textarea>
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
                    @checked(old('is_published', $karya->is_published))>
                <label for="is_published" class="form-check-label small fw-semibold text-navy">Terbitkan di halaman publik</label>
            </div>
        </div>

        <div class="col-12">
            <label for="gambar" class="form-label fw-semibold small text-navy">Foto Karya</label>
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

            <div class="mt-3 {{ $karya->exists ? '' : 'd-none' }}" id="gambarPreviewWrap">
                <img
                    id="gambarPreview"
                    src="{{ $karya->exists ? $karya->gambar : '' }}"
                    alt="Pratinjau foto karya warga"
                    class="admin-upload-preview">
            </div>
        </div>

        <div class="col-12 pt-2 border-top d-flex flex-wrap gap-2">
            <button type="submit" class="btn btn-gov-primary">Simpan Karya Warga</button>
            <a href="{{ route('admin.karya.index') }}" class="btn btn-gov-outline">Kembali</a>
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
