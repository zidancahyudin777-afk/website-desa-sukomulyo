<?php

namespace App\Providers;

use App\Models\PengaduanWarga;
use App\Models\PermohonanSurat;
use App\Policies\LaporanPolicy;
use App\Policies\SuratPolicy;
use Carbon\Carbon;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Carbon::setLocale('id');

        Gate::policy(PermohonanSurat::class, SuratPolicy::class);
        Gate::policy(PengaduanWarga::class, LaporanPolicy::class);

        RateLimiter::for('esurat', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip());
        });

        RateLimiter::for('elapor', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip());
        });

        RateLimiter::for('tracking', function (Request $request) {
            $kode = strtoupper(preg_replace('/[^A-Z0-9\-]/', '', trim((string) ($request->query('kode') ?: $request->query('tiket') ?: ''))) ?? '');
            $pesan429 = static fn () => response(
                'Terlalu banyak percobaan pelacakan. Mohon tunggu 1 menit sebelum mencoba kembali.',
                429,
                ['Content-Type' => 'text/plain; charset=UTF-8']
            );

            $limits = [
                Limit::perMinute(15)->by('track-ip:' . $request->ip())->response($pesan429),
            ];

            if ($kode !== '') {
                $limits[] = Limit::perMinute(5)->by('track-code:' . $request->ip() . '|' . $kode)->response($pesan429);
            }

            return $limits;
        });

        RateLimiter::for('admin-login', function (Request $request) {
            $email = strtolower(trim((string) $request->input('email')));

            return Limit::perMinute(5)->by($email . '|' . $request->ip());
        });
    }
}
