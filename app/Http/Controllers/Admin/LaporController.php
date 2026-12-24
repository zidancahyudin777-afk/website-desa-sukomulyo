<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\LayananController;
use App\Models\PengaduanWarga;
use App\Support\AuditLogger;
use Illuminate\Http\Request;

class LaporController extends Controller
{
    public const STATUS_LIST = [
        'diterima' => 'Diterima',
        'diproses' => 'Diproses',
        'selesai' => 'Selesai',
        'ditolak' => 'Ditolak',
    ];

    public function index(Request $request)
    {
        $statusAktif = trim((string) $request->query('status', ''));
        $kategoriAktif = trim((string) $request->query('kategori', ''));
        $kataKunci = trim((string) $request->query('q', ''));

        $query = PengaduanWarga::query()->latest();

        if ($statusAktif !== '' && array_key_exists($statusAktif, self::STATUS_LIST)) {
            $query->where('status', $statusAktif);
        } else {
            $statusAktif = '';
        }

        if ($kategoriAktif !== '' && array_key_exists($kategoriAktif, LayananController::KATEGORI_LAPORAN)) {
            $query->where('kategori_laporan', $kategoriAktif);
        } else {
            $kategoriAktif = '';
        }

        if ($kataKunci !== '') {
            $query->where(function ($q) use ($kataKunci) {
                $q->where('nomor_tiket', 'like', '%' . $kataKunci . '%')
                    ->orWhere('nama_pelapor', 'like', '%' . $kataKunci . '%');
            });
        }

        return view('admin.lapor.index', [
            'daftarPengaduan' => $query->paginate(15)->withQueryString(),
            'statusList' => self::STATUS_LIST,
            'kategoriLaporan' => LayananController::KATEGORI_LAPORAN,
            'statusAktif' => $statusAktif,
            'kategoriAktif' => $kategoriAktif,
            'kataKunci' => $kataKunci,
        ]);
    }

    public function show(PengaduanWarga $pengaduan)
    {
        AuditLogger::catat('lihat_lapor', $pengaduan, "Melihat detail pengaduan {$pengaduan->nomor_tiket}");

        return view('admin.lapor.show', [
            'pengaduan' => $pengaduan,
            'statusList' => self::STATUS_LIST,
            'kategoriLaporan' => LayananController::KATEGORI_LAPORAN,
        ]);
    }

    public function update(Request $request, PengaduanWarga $pengaduan)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:' . implode(',', array_keys(self::STATUS_LIST))],
            'tanggapan_admin' => ['nullable', 'string', 'max:2000'],
        ], [
            'status.required' => 'Status laporan wajib dipilih.',
            'status.in' => 'Status laporan tidak valid.',
            'tanggapan_admin.max' => 'Tanggapan petugas maksimal 2000 karakter.',
        ]);

        $tanggapan = isset($validated['tanggapan_admin'])
            ? strip_tags(trim($validated['tanggapan_admin']))
            : null;

        $pengaduan->update([
            'status' => $validated['status'],
            'tanggapan_admin' => $tanggapan !== '' ? $tanggapan : null,
        ]);

        AuditLogger::catat('update_lapor', $pengaduan, "Mengubah status {$pengaduan->nomor_tiket} menjadi {$pengaduan->status}");

        return back()->with('admin_status', "Status pengaduan {$pengaduan->nomor_tiket} berhasil diperbarui.");
    }
}
