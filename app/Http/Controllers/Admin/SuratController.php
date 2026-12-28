<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\LayananController;
use App\Models\PermohonanSurat;
use App\Support\AuditLogger;
use Illuminate\Http\Request;

class SuratController extends Controller
{
    public const STATUS_LIST = [
        'menunggu' => 'Menunggu',
        'diproses' => 'Diproses',
        'selesai' => 'Selesai',
        'ditolak' => 'Ditolak',
    ];

    public function index(Request $request)
    {
        $jenisSurat = config('surat.jenis', LayananController::JENIS_SURAT);
        $statusAktif = trim((string) $request->query('status', ''));
        $jenisAktif = trim((string) $request->query('jenis', ''));
        $kataKunci = trim((string) $request->query('q', ''));

        $query = PermohonanSurat::query()->latest('created_at')->orderByDesc('id');

        if ($statusAktif !== '' && array_key_exists($statusAktif, self::STATUS_LIST)) {
            $query->where('status', $statusAktif);
        } else {
            $statusAktif = '';
        }

        if ($jenisAktif === 'lainnya') {
            $query->where(function ($q) use ($jenisSurat) {
                $q->whereNull('jenis_surat')
                    ->orWhereNotIn('jenis_surat', array_keys($jenisSurat));
            });
        } elseif ($jenisAktif !== '' && array_key_exists($jenisAktif, $jenisSurat)) {
            $query->where('jenis_surat', $jenisAktif);
        } else {
            $jenisAktif = '';
        }

        if ($kataKunci !== '') {
            $query->where(function ($q) use ($kataKunci) {
                $q->where('nama_lengkap', 'like', '%' . $kataKunci . '%')
                    ->orWhere('kode_referensi', 'like', '%' . $kataKunci . '%');
            });
        }

        return view('admin.surat.index', [
            'daftarSurat' => $query->paginate(15)->withQueryString(),
            'statusList' => self::STATUS_LIST,
            'jenisSurat' => $jenisSurat,
            'statusAktif' => $statusAktif,
            'jenisAktif' => $jenisAktif,
            'kataKunci' => $kataKunci,
        ]);
    }

    public function show(PermohonanSurat $surat)
    {
        AuditLogger::catat('lihat_surat', $surat, "Melihat detail permohonan {$surat->kode_referensi}");

        return view('admin.surat.show', [
            'surat' => $surat,
            'statusList' => self::STATUS_LIST,
            'jenisSurat' => config('surat.jenis', LayananController::JENIS_SURAT),
        ]);
    }

    public function update(Request $request, PermohonanSurat $surat)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:' . implode(',', array_keys(self::STATUS_LIST))],
            'catatan_petugas' => ['required_if:status,ditolak', 'nullable', 'string', 'max:1000'],
        ], [
            'status.required' => 'Status permohonan wajib dipilih.',
            'status.in' => 'Status permohonan tidak valid.',
            'catatan_petugas.required_if' => 'Catatan petugas wajib diisi jika permohonan ditolak.',
            'catatan_petugas.max' => 'Catatan petugas maksimal 1000 karakter.',
        ]);

        $catatan = isset($validated['catatan_petugas'])
            ? strip_tags(trim($validated['catatan_petugas']))
            : null;

        $surat->update([
            'status' => $validated['status'],
            'catatan_petugas' => $catatan !== '' ? $catatan : null,
        ]);

        AuditLogger::catat('update_surat', $surat, "Mengubah status {$surat->kode_referensi} menjadi {$surat->status}");

        return back()->with('admin_status', "Status permohonan {$surat->kode_referensi} berhasil diperbarui.");
    }
}
