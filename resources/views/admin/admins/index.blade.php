@extends('layouts.admin')

@section('title', 'Manajemen Admin')

@section('content')
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <span class="editorial-eyebrow">Pengaturan Akses</span>
                <h1 class="editorial-title mb-0">Manajemen Administrator</h1>
            </div>
            <a href="{{ route('admin.admins.create') }}" class="btn btn-gov-primary">
                Tambah Admin
            </a>
        </div>

        @if (session('admin_status'))
            <div class="alert alert-success border rounded-2 mb-4" role="status">
                {{ session('admin_status') }}
            </div>
        @endif

        @if (session('admin_error'))
            <div class="alert alert-danger border rounded-2 mb-4" role="alert">
                {{ session('admin_error') }}
            </div>
        @endif

        <div class="desa-table-card mb-4">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Tanggal Dibuat</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($admins as $item)
                            <tr>
                                <td>
                                    <div class="d-flex flex-wrap align-items-center gap-2">
                                        <span class="fw-semibold text-navy">{{ $item->name }}</span>
                                        @if ($item->id === auth()->id())
                                            <span class="badge-status badge-status--info">Anda</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="small text-muted-gov">{{ $item->email }}</td>
                                <td class="small text-muted-gov">{{ $item->created_at ? $item->created_at->format('d/m/Y H:i') . ' WITA' : '-' }}</td>
                                <td class="text-end">
                                    <div class="d-inline-flex flex-wrap gap-2 justify-content-end">
                                        <a href="{{ route('admin.admins.edit', $item) }}" class="btn btn-gov-outline btn-sm">Edit</a>
                                        @if ($item->id !== auth()->id())
                                            <a href="{{ route('admin.admins.reset-password', $item) }}" class="btn btn-gov-outline btn-sm">Reset Password</a>
                                            <button
                                                type="button"
                                                class="btn btn-sm"
                                                style="color: var(--color-danger); background-color: var(--color-danger-bg); border: 1px solid #FECACA;"
                                                data-bs-toggle="modal"
                                                data-bs-target="#hapusAdminModal"
                                                data-hapus-url="{{ route('admin.admins.destroy', $item) }}"
                                                data-hapus-nama="{{ $item->name }}">
                                                Hapus
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted-gov py-4">Belum ada data administrator.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="d-flex justify-content-center">
            {{ $admins->links('pagination::bootstrap-5') }}
        </div>
    </div>

    {{-- Modal Konfirmasi Hapus --}}
    <div class="modal fade" id="hapusAdminModal" tabindex="-1" aria-labelledby="hapusAdminModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title h5 font-editorial text-navy" id="hapusAdminModalLabel">Konfirmasi Hapus Administrator</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0 text-muted-gov">
                        Apakah Anda yakin ingin menghapus akun administrator <strong class="text-navy" id="hapusAdminNama"></strong>? Tindakan ini tidak dapat dibatalkan.
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-gov-outline" data-bs-dismiss="modal">Batal</button>
                    <form id="hapusAdminForm" method="POST" action="">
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
            var modal = document.getElementById('hapusAdminModal');
            if (!modal) return;
            modal.addEventListener('show.bs.modal', function (event) {
                var button = event.relatedTarget;
                if (!button) return;
                document.getElementById('hapusAdminForm').setAttribute('action', button.getAttribute('data-hapus-url'));
                document.getElementById('hapusAdminNama').textContent = button.getAttribute('data-hapus-nama');
            });
        });
    </script>
@endsection
