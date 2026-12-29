<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Admin\LaporController;
use App\Http\Controllers\Admin\SuratController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\LayananController;
use App\Models\PengaduanWarga;
use App\Models\PermohonanSurat;
use Illuminate\Support\Facades\Gate;

class RiwayatController extends Controller
{
    public function index()
    {
        $wargaId = (int) auth('warga')->id();

        $daftarSurat = PermohonanSurat::query()
            ->where('warga_id', $wargaId)
            ->latest('created_at')
            ->orderByDesc('id')
            ->get();

        $daftarLaporan = PengaduanWarga::query()
            ->where('warga_id', $wargaId)
            ->latest('created_at')
            ->orderByDesc('id')
            ->get();

        return view('pages.warga.riwayat', [
            'warga' => auth('warga')->user(),
            'daftarSurat' => $daftarSurat,
            'daftarLaporan' => $daftarLaporan,
            'jenisSurat' => config('surat.jenis', LayananController::JENIS_SURAT),
            'statusSurat' => SuratController::STATUS_LIST,
            'kategoriLaporan' => LayananController::KATEGORI_LAPORAN,
            'statusLaporan' => LaporController::STATUS_LIST,
        ]);
    }

    public function detailSurat(int $id)
    {
        $surat = PermohonanSurat::findOrFail($id);
        Gate::forUser(auth('warga')->user())->authorize('view', $surat);

        return view('pages.warga.detail-surat', [
            'surat' => $surat,
            'jenisSurat' => config('surat.jenis', LayananController::JENIS_SURAT),
            'statusSurat' => SuratController::STATUS_LIST,
        ]);
    }

    public function detailLaporan(int $id)
    {
        $laporan = PengaduanWarga::findOrFail($id);
        Gate::forUser(auth('warga')->user())->authorize('view', $laporan);

        return view('pages.warga.detail-laporan', [
            'laporan' => $laporan,
            'kategoriLaporan' => LayananController::KATEGORI_LAPORAN,
            'statusLaporan' => LaporController::STATUS_LIST,
        ]);
    }
}
