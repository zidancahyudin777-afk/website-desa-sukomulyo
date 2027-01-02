@extends('layouts.app')

@section('title', 'Riwayat Layanan Warga')
@section('meta_description', 'Riwayat pengajuan E-Surat dan laporan E-Lapor milik akun warga Desa Sukomulyo.')

@section('content')

    <x-page-header
        title="Riwayat Layanan Warga"
        lead="Pantau perkembangan seluruh permohonan E-Surat dan laporan E-Lapor yang Anda ajukan menggunakan akun ini."
        :breadcrumbs="[['label' => 'Akun Warga'], ['label' => 'Riwayat']]"
    />

    <section class="home-section" aria-labelledby="riwayat-surat-title">
        <div class="container">
            @if (session('warga_status'))
                <div class="alert alert-success border rounded-2 mb-4" role="status">
                    {{ session('warga_status') }}
                </div>
            @endif

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 pb-4 mb-4 hairline-bottom">
                <div>
                    <span class="home-eyebrow">Akun Aktif</span>
                    <div class="fw-semibold text-navy">{{ $warga->name }} <span class="text-muted-gov fw-normal">({{ $warga->email }})</span></div>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('esurat.index') }}" class="btn btn-gov-primary btn-sm">Ajukan E-Surat</a>
                    <a href="{{ route('elapor.index') }}" class="btn btn-gov-outline btn-sm">Buat E-Lapor</a>
                    <form action="{{ route('warga.logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm">Keluar</button>
                    </form>
                </div>
            </div>

            {{-- Riwayat E-Surat --}}
            <div class="mb-5">
                <h2 id="riwayat-surat-title" class="h4 font-editorial text-navy mb-3">Riwayat Permohonan E-Surat</h2>
                <div class="desa-table-card">
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead>
                                <tr>
                                    <th>Kode Referensi</th>
                                    <th>Jenis Surat</th>
                                    <th>Waktu Pengajuan</th>
                                    <th>Status</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($daftarSurat as $surat)
                                    @php
                                        $badgeClass = match ($surat->status) {
                                            'selesai' => 'badge-status--success',
                                            'diproses' => 'badge-status--info',
                                            'ditolak' => 'badge-status--danger',
                                            default => 'badge-status--warning',
                                        };
                                    @endphp
                                    <tr>
                                        <td class="fw-semibold text-navy">{{ $surat->kode_referensi }}</td>
                                        <td>{{ $jenisSurat[$surat->jenis_surat]['nama'] ?? $surat->jenis_surat }}</td>
                                        <td class="small text-muted-gov">{{ $surat->created_at ? $surat->created_at->timezone('Asia/Makassar')->format('d/m/Y H:i') . ' WITA' : '-' }}</td>
                                        <td><span class="badge-status {{ $badgeClass }}">{{ $statusSurat[$surat->status] ?? ucfirst($surat->status) }}</span></td>
                                        <td class="text-end">
                                            <a href="{{ route('warga.riwayat.surat', $surat->id) }}" class="btn btn-gov-outline btn-sm">Detail</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted-gov py-4">Belum ada permohonan E-Surat yang tercatat pada akun Anda.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Riwayat E-Lapor --}}
            <div>
                <h2 id="riwayat-laporan-title" class="h4 font-editorial text-navy mb-3">Riwayat Laporan E-Lapor</h2>
                <div class="desa-table-card">
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead>
                                <tr>
                                    <th>Nomor Tiket</th>
                                    <th>Judul Laporan</th>
                                    <th>Kategori</th>
                                    <th>Waktu Laporan</th>
                                    <th>Status</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($daftarLaporan as $laporan)
                                    @php
                                        $badgeClass = match ($laporan->status) {
                                            'selesai' => 'badge-status--success',
                                            'diproses' => 'badge-status--info',
                                            'ditolak' => 'badge-status--danger',
                                            default => 'badge-status--warning',
                                        };
                                    @endphp
                                    <tr>
                                        <td class="fw-semibold text-navy">{{ $laporan->nomor_tiket }}</td>
                                        <td>{{ $laporan->judul_laporan }}</td>
                                        <td class="small">{{ $kategoriLaporan[$laporan->kategori_laporan] ?? $laporan->kategori_laporan }}</td>
                                        <td class="small text-muted-gov">{{ $laporan->created_at ? $laporan->created_at->timezone('Asia/Makassar')->format('d/m/Y H:i') . ' WITA' : '-' }}</td>
                                        <td><span class="badge-status {{ $badgeClass }}">{{ $statusLaporan[$laporan->status] ?? ucfirst($laporan->status) }}</span></td>
                                        <td class="text-end">
                                            <a href="{{ route('warga.riwayat.laporan', $laporan->id) }}" class="btn btn-gov-outline btn-sm">Detail</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted-gov py-4">Belum ada laporan E-Lapor yang tercatat pada akun Anda.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
