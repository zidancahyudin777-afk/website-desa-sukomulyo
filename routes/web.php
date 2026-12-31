<?php

use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\BerkasController as AdminBerkasController;
use App\Http\Controllers\Admin\BeritaController as AdminBeritaController;
use App\Http\Controllers\Admin\GaleriController as AdminGaleriController;
use App\Http\Controllers\Admin\HeroController as AdminHeroController;
use App\Http\Controllers\Admin\KaryaWargaController as AdminKaryaWargaController;
use App\Http\Controllers\Admin\LaporController as AdminLaporController;
use App\Http\Controllers\Admin\PasswordController as AdminPasswordController;
use App\Http\Controllers\Admin\SuratController as AdminSuratController;
use App\Http\Controllers\Admin\UmkmController as AdminUmkmController;
use App\Http\Controllers\Admin\WisataController as AdminWisataController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\PotensiController;
use App\Http\Controllers\Warga\AuthController as WargaAuthController;
use App\Http\Controllers\Warga\GoogleAuthController as WargaGoogleAuthController;
use App\Http\Controllers\Warga\RiwayatController as WargaRiwayatController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $utama = \App\Models\Berita::published()->where('is_utama', true)->first()
        ?? \App\Models\Berita::published()->first();

    return view('pages.home', [
        'beritaUtama' => $utama,
        'beritaLainnya' => \App\Models\Berita::published()
            ->when($utama, fn ($q) => $q->where('id', '!=', $utama->id))
            ->take(3)
            ->get(),
        'potensi' => [
            'wisata' => \App\Models\Wisata::published()->latest('created_at')->orderByDesc('id')->first(),
            'umkm' => \App\Models\Umkm::published()->latest('created_at')->orderByDesc('id')->first(),
            'karya' => \App\Models\KaryaWarga::published()->latest('created_at')->orderByDesc('id')->first(),
        ],
        'heroSlides' => \App\Models\HeroSlide::published()->get(),
    ]);
})->name('home');

Route::get('/profil', function () {
    return view('pages.profil.index');
})->name('profil.index');

Route::view('/statistik', 'pages.statistik')->name('statistik');
Route::view('/struktur-organisasi', 'pages.struktur-organisasi')->name('struktur-organisasi');

Route::get('/berita', [BeritaController::class, 'index'])->name('berita.index');
Route::get('/berita/{slug}', [BeritaController::class, 'show'])
    ->where('slug', '[a-z0-9]+(?:-[a-z0-9]+)*')
    ->name('berita.show');

Route::get('/galeri', [GaleriController::class, 'index'])->name('galeri.index');

Route::get('/layanan/e-surat', [LayananController::class, 'esurat'])->name('esurat.index');
Route::post('/layanan/e-surat', [LayananController::class, 'submitEsurat'])
    ->middleware('throttle:esurat')
    ->name('esurat.store');
Route::get('/layanan/status-permohonan', [LayananController::class, 'statusPermohonan'])
    ->middleware('throttle:tracking')
    ->name('layanan.status-permohonan');

Route::get('/layanan/e-lapor', [LayananController::class, 'elapor'])->name('elapor.index');
Route::post('/layanan/e-lapor', [LayananController::class, 'submitElapor'])
    ->middleware('throttle:elapor')
    ->name('elapor.store');
Route::get('/layanan/e-lapor/lacak', [LayananController::class, 'trackingElapor'])
    ->middleware('throttle:tracking')
    ->name('elapor.tracking');

Route::get('/potensi/wisata', [PotensiController::class, 'wisata'])->name('wisata.index');
Route::get('/potensi/umkm', [PotensiController::class, 'umkm'])->name('umkm.index');
Route::get('/potensi/karya-warga', [PotensiController::class, 'karya'])->name('karya.index');

/* Pengalihan path singkat agar tidak 404 */
Route::redirect('/wisata', '/potensi/wisata', 301);
Route::redirect('/umkm', '/potensi/umkm', 301);
Route::redirect('/karya', '/potensi/karya-warga', 301);

Route::view('/kebijakan-privasi', 'pages.privasi.index')->name('privasi.index');

/* Portal Akun Warga (Guard Terpisah `warga`, Tidak Mengganggu Auth Admin) */
Route::prefix('warga')->name('warga.')->group(function () {
    Route::middleware('guest:warga')->group(function () {
        Route::get('/register', [WargaAuthController::class, 'showRegister'])->name('register');
        Route::post('/register', [WargaAuthController::class, 'register'])
            ->middleware('throttle:5,1')
            ->name('register.store');
        Route::get('/login', [WargaAuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [WargaAuthController::class, 'login'])
            ->middleware('throttle:5,1')
            ->name('login.attempt');
        Route::get('/auth/google/redirect', [WargaGoogleAuthController::class, 'redirect'])
            ->middleware('throttle:10,1')
            ->name('auth.google.redirect');
        Route::get('/auth/google/callback', [WargaGoogleAuthController::class, 'callback'])
            ->middleware('throttle:10,1')
            ->name('auth.google.callback');
    });

    Route::middleware('auth:warga')->group(function () {
        Route::post('/logout', [WargaAuthController::class, 'logout'])->name('logout');
        Route::get('/riwayat', [WargaRiwayatController::class, 'index'])->name('riwayat');
        Route::get('/riwayat/surat/{id}', [WargaRiwayatController::class, 'detailSurat'])
            ->whereNumber('id')
            ->name('riwayat.surat');
        Route::get('/riwayat/laporan/{id}', [WargaRiwayatController::class, 'detailLaporan'])
            ->whereNumber('id')
            ->name('riwayat.laporan');
    });
});

/* Fallback serve file storage (untuk shared hosting tanpa symlink storage:link) */
Route::get('/storage/{path}', function (string $path) {
    $normalized = str_replace('\\', '/', $path);
    if ($normalized === '' || str_contains($normalized, '..') || str_starts_with($normalized, '/')) {
        abort(404);
    }

    $disk = \Illuminate\Support\Facades\Storage::disk('public');
    if (! $disk->exists($normalized)) {
        abort(404);
    }

    return response()->file($disk->path($normalized), [
        'Cache-Control' => 'public, max-age=2592000',
    ]);
})->where('path', '.*')->name('storage.serve');

/* Endpoint cron opsional untuk layanan eksternal (mis. cron-job.org) */
Route::get('/cron/pdp-bersihkan', function (\Illuminate\Http\Request $request) {
    $expected = (string) config('app.cron_token');
    $provided = (string) $request->query('token', '');

    if ($expected === '' || ! hash_equals($expected, $provided)) {
        abort(403);
    }

    \Illuminate\Support\Facades\Artisan::call('pdp:bersihkan', ['--hari' => 365]);

    return response("OK: Pembersihan data retensi PDP selesai.\n", 200, [
        'Content-Type' => 'text/plain; charset=UTF-8',
    ]);
})->name('cron.pdp');

/* Panel Administrasi Resmi (Dilindungi Auth + AdminMiddleware + Rate Limiter) */
Route::get('/admin/login', [AdminController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])
    ->middleware('throttle:admin-login')
    ->name('admin.login.attempt');

Route::middleware(['auth:web', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::post('/logout', [AdminController::class, 'logout'])->name('logout');
    Route::get('/surat', [AdminSuratController::class, 'index'])->name('surat.index');
    Route::get('/surat/{surat}', [AdminSuratController::class, 'show'])->name('surat.show');
    Route::patch('/surat/{surat}', [AdminSuratController::class, 'update'])->name('surat.update');
    Route::patch('/surat/{surat}/cetak-data', [AdminSuratController::class, 'simpanCetakData'])->name('surat.cetak-data.update');
    Route::get('/surat/{surat}/cetak', [AdminSuratController::class, 'cetak'])->name('surat.cetak');

    Route::get('/lapor', [AdminLaporController::class, 'index'])->name('lapor.index');
    Route::get('/lapor/{pengaduan}', [AdminLaporController::class, 'show'])->name('lapor.show');
    Route::patch('/lapor/{pengaduan}', [AdminLaporController::class, 'update'])->name('lapor.update');
    Route::patch('/pengaduan/{pengaduan}', [AdminLaporController::class, 'update'])->name('pengaduan.update');

    Route::get('/password', [AdminPasswordController::class, 'edit'])->name('password.edit');
    Route::put('/password', [AdminPasswordController::class, 'update'])->name('password.update');
    Route::get('/audit-log', [AuditLogController::class, 'index'])->name('audit.index');
    Route::get('/berkas/{modul}/{id}/{kolom}', [AdminBerkasController::class, 'unduh'])
        ->where(['modul' => 'surat|lapor', 'id' => '[0-9]+', 'kolom' => '[a-z_]+'])
        ->name('berkas.unduh');

    Route::resource('admins', AdminUserController::class)
        ->parameters(['admins' => 'adminUser'])
        ->except(['show']);
    Route::get('/admins/{adminUser}/reset-password', [AdminUserController::class, 'resetPasswordForm'])
        ->name('admins.reset-password');
    Route::patch('/admins/{adminUser}/reset-password', [AdminUserController::class, 'resetPassword'])
        ->name('admins.reset-password.update');
    Route::resource('berita', AdminBeritaController::class)
        ->parameters(['berita' => 'berita'])
        ->except(['show']);
    Route::resource('hero', AdminHeroController::class)
        ->parameters(['hero' => 'hero'])
        ->except(['show']);
    Route::resource('galeri', AdminGaleriController::class)
        ->parameters(['galeri' => 'galeri'])
        ->except(['show']);
    Route::resource('wisata', AdminWisataController::class)
        ->parameters(['wisata' => 'wisata'])
        ->except(['show']);
    Route::resource('umkm', AdminUmkmController::class)
        ->parameters(['umkm' => 'umkm'])
        ->except(['show']);
    Route::resource('karya-warga', AdminKaryaWargaController::class)
        ->names('karya')
        ->parameters(['karya-warga' => 'karya'])
        ->except(['show']);
});
