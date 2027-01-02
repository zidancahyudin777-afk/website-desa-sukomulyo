<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Galeri;
use App\Models\KaryaWarga;
use App\Models\PengaduanWarga;
use App\Models\PermohonanSurat;
use App\Models\Umkm;
use App\Models\Wisata;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function showLogin()
    {
        if (Auth::check() && Auth::user()?->is_admin) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $throttleKey = Str::lower($credentials['email']) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => "Terlalu banyak percobaan login. Silakan coba lagi dalam {$seconds} detik."]);
        }

        if (! Auth::attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
            'is_admin' => true,
        ])) {
            RateLimiter::hit($throttleKey, 60);

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Email atau kata sandi tidak sesuai, atau akun tidak memiliki akses administrator.']);
        }

        RateLimiter::clear($throttleKey);
        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function dashboard()
    {
        return view('admin.dashboard', [
            'daftarSurat' => PermohonanSurat::latest('created_at')->orderByDesc('id')->take(5)->get(),
            'daftarPengaduan' => PengaduanWarga::latest('created_at')->orderByDesc('id')->take(5)->get(),
            'jenisSurat' => config('surat.jenis', LayananController::JENIS_SURAT),
            'kategoriLaporan' => LayananController::KATEGORI_LAPORAN,
            'statistik' => [
                'total_surat' => PermohonanSurat::count(),
                'surat_menunggu' => PermohonanSurat::where('status', 'menunggu')->count(),
                'surat_diproses' => PermohonanSurat::where('status', 'diproses')->count(),
                'surat_selesai' => PermohonanSurat::where('status', 'selesai')->count(),
                'surat_ditolak' => PermohonanSurat::where('status', 'ditolak')->count(),
                'total_pengaduan' => PengaduanWarga::count(),
                'pengaduan_baru' => PengaduanWarga::where('status', 'diterima')->count(),
                'pengaduan_diproses' => PengaduanWarga::where('status', 'diproses')->count(),
                'pengaduan_selesai' => PengaduanWarga::where('status', 'selesai')->count(),
                'pengaduan_ditolak' => PengaduanWarga::where('status', 'ditolak')->count(),
                'total_berita' => Berita::count(),
                'total_galeri' => Galeri::count(),
                'total_wisata' => Wisata::count(),
                'total_umkm' => Umkm::count(),
                'total_karya' => KaryaWarga::count(),
            ],
        ]);
    }

    public function updateSurat(Request $request, PermohonanSurat $surat)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:menunggu,diproses,selesai,ditolak'],
            'catatan_petugas' => ['nullable', 'string', 'max:500'],
        ]);

        $surat->update([
            'status' => $validated['status'],
            'catatan_petugas' => $validated['catatan_petugas'] ? strip_tags(trim($validated['catatan_petugas'])) : null,
        ]);

        return back()->with('admin_status', "Status permohonan {$surat->kode_referensi} diperbarui.");
    }

    public function updatePengaduan(Request $request, PengaduanWarga $pengaduan)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:diterima,diproses,selesai,ditolak'],
            'tanggapan_admin' => ['nullable', 'string', 'max:500'],
        ]);

        $pengaduan->update([
            'status' => $validated['status'],
            'tanggapan_admin' => $validated['tanggapan_admin'] ? strip_tags(trim($validated['tanggapan_admin'])) : null,
        ]);

        return back()->with('admin_status', "Status pengaduan {$pengaduan->nomor_tiket} diperbarui.");
    }
}
