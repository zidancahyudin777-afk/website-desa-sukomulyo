<div class="layanan-form-panel admin-form-wrap">
    <div class="row g-4">
        <div class="col-md-8">
            <label for="judul" class="form-label fw-semibold small text-navy">Judul Hero (Opsional)</label>
            <input
                type="text"
                id="judul"
                name="judul"
                value="{{ old('judul', $hero->judul) }}"
                placeholder="Kosongkan untuk memakai judul default"
                class="form-control @error('judul') is-invalid @enderror"
                maxlength="120">
            @error('judul')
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
                value="{{ old('urutan', $hero->urutan ?? 0) }}"
                class="form-control @error('urutan') is-invalid @enderror">
            @error('urutan')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-12">
            <label for="subjudul" class="form-label fw-semibold small text-navy">Subjudul Hero (Opsional)</label>
            <input
                type="text"
                id="subjudul"
                name="subjudul"
                value="{{ old('subjudul', $hero->subjudul) }}"
                placeholder="Kosongkan untuk memakai subjudul default"
                class="form-control @error('subjudul') is-invalid @enderror"
                maxlength="200">
            @error('subjudul')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-12">
            <label for="teks_alt" class="form-label fw-semibold small text-navy">Teks Alternatif Gambar (Aksesibilitas)</label>
            <input
                type="text"
                id="teks_alt"
                name="teks_alt"
                value="{{ old('teks_alt', $hero->teks_alt) }}"
                placeholder="Contoh: Pemandangan udara Balai Desa Sukomulyo"
                class="form-control @error('teks_alt') is-invalid @enderror"
                maxlength="160">
            @error('teks_alt')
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
                    @checked(old('is_published', $hero->is_published))>
                <label for="is_published" class="form-check-label small fw-semibold text-navy">Tampilkan di slider hero beranda</label>
            </div>
        </div>

        <div class="col-12">
            <label for="gambar" class="form-label fw-semibold small text-navy">
                Foto Latar Hero @if (! $hero->exists)<span class="text-danger">*</span>@endif
            </label>
            <input
                type="file"
                id="gambar"
                name="gambar"
                accept="image/jpeg,image/png,image/webp"
                class="form-control @error('gambar') is-invalid @enderror"
                @if (! $hero->exists) required @endif>
            @error('gambar')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <div class="form-text">Disarankan foto lanskap rasio 16:9 resolusi tinggi (min. 1600×900 px). Format JPG, JPEG, PNG, atau WEBP (maksimal 4 MB).</div>

            <div class="mt-3 {{ $hero->exists && $hero->gambar ? '' : 'd-none' }}" id="gambarPreviewWrap">
                <img
                    id="gambarPreview"
                    src="{{ $hero->exists && $hero->gambar ? $hero->gambar : '' }}"
                    alt="Pratinjau foto hero beranda"
                    class="admin-upload-preview"
                    style="aspect-ratio: 16 / 9; width: 100%; max-width: 480px; object-fit: cover;">
            </div>
        </div>

        <div class="col-12 pt-2 border-top d-flex flex-wrap gap-2">
            <button type="submit" class="btn btn-gov-primary">Simpan Gambar Hero</button>
            <a href="{{ route('admin.hero.index') }}" class="btn btn-gov-outline">Kembali</a>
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
