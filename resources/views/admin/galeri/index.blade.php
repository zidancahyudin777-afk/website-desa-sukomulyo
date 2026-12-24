@extends('layouts.admin')

@section('title', 'Kelola Galeri Kegiatan')

@section('content')
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <span class="editorial-eyebrow">Manajemen Konten Publik</span>
                <h1 class="editorial-title mb-0">Kelola Galeri Kegiatan</h1>
            </div>
            <a href="{{ route('admin.galeri.create') }}" class="btn btn-gov-primary">
                Tambah Dokumentasi
            </a>
        </div>

        @if (session('admin_status'))
            <div class="alert alert-success border rounded-2 mb-4" role="status">
                {{ session('admin_status') }}
            </div>
        @endif

        <div class="desa-info-card mb-4">
            <form action="{{ route('admin.galeri.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-5 col-lg-4">
                    <label for="filter_kategori" class="form-label fw-semibold small text-navy mb-1">Filter Kategori</label>
                    <select name="kategori" id="filter_kategori" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach ($kategoriList as $kat)
                            <option value="{{ $kat }}" @selected($kategoriAktif === $kat)>{{ $kat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-auto d-flex gap-2">
                    <button type="submit" class="btn btn-gov-primary">Terapkan</button>
                    @if ($kategoriAktif !== '')
                        <a href="{{ route('admin.galeri.index') }}" class="btn btn-gov-outline">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        <div class="desa-table-card mb-4">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Urutan</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($galeri as $item)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        @if ($item->getRawOriginal('gambar'))
                                            <img src="{{ $item->gambar }}" alt="{{ $item->judul }}" class="rounded-1 border flex-shrink-0" style="width: 56px; height: 40px; object-fit: cover;">
                                        @endif
                                        <div>
                                            <div class="fw-semibold text-navy">{{ $item->judul }}</div>
                                            @if ($item->deskripsi)
                                                <div class="small text-muted-gov">{{ \Illuminate\Support\Str::limit($item->deskripsi, 70) }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td><span class="desa-news-badge">{{ $item->kategori }}</span></td>
                                <td class="small text-muted-gov">{{ $item->urutan }}</td>
                                <td>
                                    @if ($item->is_published)
                                        <span class="badge-status badge-status--success">Terbit</span>
                                    @else
                                        <span class="badge-status badge-status--warning">Draf</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex flex-wrap gap-2 justify-content-end">
                                        <a href="{{ route('admin.galeri.edit', $item) }}" class="btn btn-gov-outline btn-sm">Edit</a>
                                        <button
                                            type="button"
                                            class="btn btn-sm"
                                            style="color: var(--color-danger); background-color: var(--color-danger-bg); border: 1px solid #FECACA;"
                                            data-bs-toggle="modal"
                                            data-bs-target="#hapusGaleriModal"
                                            data-hapus-url="{{ route('admin.galeri.destroy', $item) }}"
                                            data-hapus-judul="{{ $item->judul }}">
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted-gov py-4">Belum ada data galeri kegiatan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="d-flex justify-content-center">
            {{ $galeri->links('pagination::bootstrap-5') }}
        </div>
    </div>

    <div class="modal fade" id="hapusGaleriModal" tabindex="-1" aria-labelledby="hapusGaleriModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title h5 font-editorial text-navy" id="hapusGaleriModalLabel">Konfirmasi Hapus Dokumentasi</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0 text-muted-gov">Apakah Anda yakin ingin menghapus dokumentasi <strong class="text-navy" id="hapusGaleriJudul"></strong>? Tindakan ini tidak dapat dibatalkan.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-gov-outline" data-bs-dismiss="modal">Batal</button>
                    <form id="hapusGaleriForm" method="POST" action="">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn fw-semibold" style="color: var(--color-white); background-color: var(--color-danger); border-color: var(--color-danger);">Ya, Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var modal = document.getElementById('hapusGaleriModal');
            if (!modal) return;
            modal.addEventListener('show.bs.modal', function (event) {
                var button = event.relatedTarget;
                if (!button) return;
                document.getElementById('hapusGaleriForm').setAttribute('action', button.getAttribute('data-hapus-url'));
                document.getElementById('hapusGaleriJudul').textContent = button.getAttribute('data-hapus-judul');
            });
        });
    </script>
@endsection
