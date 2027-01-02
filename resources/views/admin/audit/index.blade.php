@extends('layouts.admin')

@section('title', 'Audit Log Akses Data')

@section('content')
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <span class="home-eyebrow">Keamanan &amp; Kepatuhan UU PDP</span>
                <h1 class="editorial-title mb-0">Audit Log Akses Data Sensitif</h1>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-gov-outline">Kembali ke Dashboard</a>
        </div>

        <div class="desa-info-card mb-4">
            <form action="{{ route('admin.audit.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="filter_aksi" class="form-label fw-semibold small text-navy mb-1">Jenis Aksi</label>
                    <select name="aksi" id="filter_aksi" class="form-select">
                        <option value="">Semua Aksi</option>
                        @foreach ($aksiList as $kode => $label)
                            <option value="{{ $kode }}" @selected($aksiAktif === $kode)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="filter_user" class="form-label fw-semibold small text-navy mb-1">Administrator</label>
                    <select name="user_id" id="filter_user" class="form-select">
                        <option value="">Semua Admin</option>
                        @foreach ($adminList as $adm)
                            <option value="{{ $adm->id }}" @selected((string) $userAktif === (string) $adm->id)>{{ $adm->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-auto d-flex gap-2">
                    <button type="submit" class="btn btn-gov-primary">Terapkan</button>
                    @if ($aksiAktif !== '' || $userAktif !== '')
                        <a href="{{ route('admin.audit.index') }}" class="btn btn-gov-outline">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        <div class="desa-table-card mb-4">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Admin</th>
                            <th>Aksi</th>
                            <th>Referensi</th>
                            <th>IP</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($logs as $log)
                            @php
                                $badgeClass = str_starts_with($log->aksi, 'update_') ? 'badge-status--info' : 'badge-status--warning';
                            @endphp
                            <tr>
                                <td class="small text-muted-gov">{{ $log->created_at ? $log->created_at->timezone('Asia/Makassar')->format('d/m/Y H:i:s') . ' WITA' : '-' }}</td>
                                <td class="fw-semibold text-navy">{{ $log->user?->name ?? 'Sistem' }}</td>
                                <td><span class="badge-status {{ $badgeClass }}">{{ $aksiList[$log->aksi] ?? ucwords(str_replace('_', ' ', (string) $log->aksi)) }}</span></td>
                                <td class="small text-muted-gov">{{ $log->ringkasan ?? '-' }}</td>
                                <td class="small text-muted-gov admin-mono">{{ $log->ip_address ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted-gov py-4">Belum ada catatan audit log.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="d-flex justify-content-center">
            {{ $logs->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection
