@extends('layouts.admin')

@section('title', 'Kelola Berita & Pengumuman')

@section('content')
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <span class="editorial-eyebrow">Manajemen Konten Publik</span>
                <h1 class="editorial-title mb-0">Kelola Berita &amp; Pengumuman</h1>
            </div>
            <a href="{{ route('admin.berita.create') }}" class="btn btn-gov-primary">
                Tambah Berita
            </a>
        </div>

        @if (session('admin_status'))
            <div class="alert alert-success border rounded-2 mb-4" role="status">
                {{ session('admin_status') }}
            </div>
        @endif

        {{-- Filter Kategori --}}
        <div class="desa-info-card mb-4">
            <form action="{{ route('admin.berita.index') }}" method="GET" class="row g-3 align-items-end">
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
                        <a href="{{ route('admin.berita.index') }}" class="btn btn-gov-outline">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Tabel Daftar Berita --}}
        <div class="desa-table-card mb-4">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($berita as $item)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        @if ($item->getRawOriginal('gambar'))
                                            <img src="{{ $item->gambar }}" alt="{{ $item->judul }}" class="rounded-1 border flex-shrink-0" style="width: 56px; height: 40px; object-fit: cover;">
                                        @endif
                                        <div>
                                            <div class="fw-semibold text-navy">{{ $item->judul }}</div>
                                            @if ($item->is_utama)
                                                <span class="small text-muted-gov">Sorotan Utama</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="desa-news-badge">{{ $item->kategori }}</span>
                                </td>
                                <td>
                                    @if ($item->is_published)
                                        <span class="badge-status badge-status--success">Terbit</span>
                                    @else
                                        <span class="badge-status badge-status--warning">Draf</span>
                                    @endif
                                </td>
                                <td class="small text-muted-gov">
                                    {{ $item->published_at ? $item->published_at->format('d/m/Y H:i') . ' WITA' : '-' }}
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex flex-wrap gap-2 justify-content-end">
                                        <a href="{{ route('admin.berita.edit', $item) }}" class="btn btn-gov-outline btn-sm">
                                            Edit
                                        </a>
                                        <button
                                            type="button"
                                            class="btn btn-sm"
                                            style="color: var(--color-danger); background-color: var(--color-danger-bg); border: 1px solid #FECACA;"
                                            data-bs-toggle="modal"
                                            data-bs-target="#hapusBeritaModal"
                                            data-hapus-url="{{ route('admin.berita.destroy', $item) }}"
                                            data-hapus-judul="{{ $item->judul }}">
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted-gov py-4">
                                    Belum ada data berita atau pengumuman.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="d-flex justify-content-center">
            {{ $berita->links('pagination::bootstrap-5') }}
        </div>
    </div>

    {{-- Modal Konfirmasi Hapus --}}
    <div class="modal fade" id="hapusBeritaModal" tabindex="-1" aria-labelledby="hapusBeritaModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title h5 font-editorial text-navy" id="hapusBeritaModalLabel">Konfirmasi Hapus Berita</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0 text-muted-gov">
                        Apakah Anda yakin ingin menghapus berita <strong class="text-navy" id="hapusBeritaJudul"></strong>? Tindakan ini tidak dapat dibatalkan.
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-gov-outline" data-bs-dismiss="modal">Batal</button>
                    <form id="hapusBeritaForm" method="POST" action="">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn fw-semibold" style="color: var(--color-white); background-color: var(--color-danger); border-color: var(--color-danger);">
                            Ya, Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var modal = document.getElementById('hapusBeritaModal');
            if (!modal) return;
            modal.addEventListener('show.bs.modal', function (event) {
                var button = event.relatedTarget;
                if (!button) return;
                document.getElementById('hapusBeritaForm').setAttribute('action', button.getAttribute('data-hapus-url'));
                document.getElementById('hapusBeritaJudul').textContent = button.getAttribute('data-hapus-judul');
            });
        });
    </script>
@endsection
