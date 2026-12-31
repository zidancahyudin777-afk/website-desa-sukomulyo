<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public const AKSI_LIST = [
        'lihat_surat' => 'Lihat Detail E-Surat',
        'update_surat' => 'Ubah Status E-Surat',
        'update_cetak_surat' => 'Ubah Data Cetak Surat',
        'cetak_surat' => 'Cetak Surat',
        'unduh_berkas' => 'Unduh Berkas',
        'lihat_lapor' => 'Lihat Detail E-Lapor',
        'update_lapor' => 'Ubah Status E-Lapor',
    ];

    public function index(Request $request)
    {
        $aksiAktif = trim((string) $request->query('aksi', ''));
        $userAktif = $request->query('user_id', '');

        $query = AuditLog::with('user')->latest();

        if ($aksiAktif !== '' && array_key_exists($aksiAktif, self::AKSI_LIST)) {
            $query->where('aksi', $aksiAktif);
        } else {
            $aksiAktif = '';
        }

        if ($userAktif !== '' && ctype_digit((string) $userAktif)) {
            $query->where('user_id', (int) $userAktif);
        } else {
            $userAktif = '';
        }

        return view('admin.audit.index', [
            'logs' => $query->paginate(20)->withQueryString(),
            'aksiList' => self::AKSI_LIST,
            'adminList' => User::where('is_admin', true)->orderBy('name')->get(['id', 'name']),
            'aksiAktif' => $aksiAktif,
            'userAktif' => $userAktif,
        ]);
    }
}
