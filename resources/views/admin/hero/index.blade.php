@extends('layouts.admin')

@section('title', 'Kelola Hero Beranda')

@section('content')
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <span class="editorial-eyebrow">Manajemen Konten Publik</span>
                <h1 class="editorial-title mb-0">Kelola Hero Beranda</h1>
            </div>
            <a href="{{ route('admin.hero.create') }}" class="btn btn-gov-primary">
                Tambah Gambar Hero
            </a>
        </div>

        @if (session('admin_status'))
            <div class="alert alert-success border rounded-2 mb-4" role="status">
                {{ session('admin_status') }}
            </div>
        @endif

        <div class="desa-table-card mb-4">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Gambar &amp; Judul</th>
                            <th>Urutan</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($slides as $slide)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        @if ($slide->gambar)
                                            <img
                                                src="{{ $slide->gambar }}"
                                                alt="{{ $slide->teks_alt ?: ($slide->judul ?: 'Gambar hero beranda') }}"
                                                class="rounded-1 border flex-shrink-0"
                                                style="width: 96px; height: 54px; object-fit: cover;">
                                        @endif
                                        <div>
                                            <div class="fw-semibold text-navy">
                                                {{ $slide->judul ?: '(Memakai judul default)' }}
                                            </div>
                                            @if ($slide->subjudul)
                                                <div class="small text-muted-gov">{{ \Illuminate\Support\Str::limit($slide->subjudul, 75) }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="small text-muted-gov">{{ $slide->urutan }}</td>
                                <td>
                                    @if ($slide->is_published)
                                        <span class="badge-status badge-status--success">Aktif</span>
                                    @else
                                        <span class="badge-status badge-status--warning">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex flex-wrap gap-2 justify-content-end">
                                        <a href="{{ route('admin.hero.edit', $slide) }}" class="btn btn-gov-outline btn-sm">Edit</a>
                                        <button
                                            type="button"
                                            class="btn btn-sm"
                                            style="color: var(--color-danger); background-color: var(--color-danger-bg); border: 1px solid #FECACA;"
                                            data-bs-toggle="modal"
                                            data-bs-target="#hapusHeroModal"
                                            data-hapus-url="{{ route('admin.hero.destroy', $slide) }}"
                                            data-hapus-judul="{{ $slide->judul ?: 'Slide Urutan #' . $slide->urutan }}">
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted-gov py-4">
                                    Belum ada gambar hero. Halaman beranda saat ini menampilkan latar belakang biru resmi bawaan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="d-flex justify-content-center">
            {{ $slides->links('pagination::bootstrap-5') }}
        </div>
    </div>

    <div class="modal fade" id="hapusHeroModal" tabindex="-1" aria-labelledby="hapusHeroModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title h5 font-editorial text-navy" id="hapusHeroModalLabel">Konfirmasi Hapus Gambar Hero</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0 text-muted-gov">Apakah Anda yakin ingin menghapus gambar hero <strong class="text-navy" id="hapusHeroJudul"></strong>? Tindakan ini tidak dapat dibatalkan.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-gov-outline" data-bs-dismiss="modal">Batal</button>
                    <form id="hapusHeroForm" method="POST" action="">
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
            var modal = document.getElementById('hapusHeroModal');
            if (!modal) return;
            modal.addEventListener('show.bs.modal', function (event) {
                var button = event.relatedTarget;
                if (!button) return;
                document.getElementById('hapusHeroForm').setAttribute('action', button.getAttribute('data-hapus-url'));
                document.getElementById('hapusHeroJudul').textContent = button.getAttribute('data-hapus-judul');
            });
        });
    </script>
@endsection
