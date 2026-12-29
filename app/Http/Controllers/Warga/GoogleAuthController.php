<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\WargaUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleAuthController extends Controller
{
    public static function isEnabled(): bool
    {
        return filled(config('services.google.client_id'))
            && filled(config('services.google.client_secret'));
    }

    public function redirect()
    {
        if (! self::isEnabled()) {
            return redirect()
                ->route('warga.login')
                ->with('warga_error', 'Login Google belum tersedia.');
        }

        return Socialite::driver('google')->redirect();
    }

    public function callback(Request $request)
    {
        if (! self::isEnabled()) {
            return redirect()
                ->route('warga.login')
                ->with('warga_error', 'Login Google belum tersedia.');
        }

        if ($request->filled('error')) {
            return redirect()
                ->route('warga.login')
                ->with('warga_error', 'Proses masuk dengan Google dibatalkan.');
        }

        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (Throwable $e) {
            Log::warning('Google OAuth warga gagal pada callback.', [
                'exception' => get_class($e),
                'message' => $e->getMessage(),
            ]);

            return redirect()
                ->route('warga.login')
                ->with('warga_error', 'Gagal memverifikasi akun Google. Silakan coba lagi atau masuk dengan email dan kata sandi.');
        }

        $googleId = trim((string) $googleUser->getId());
        $email = strtolower(trim((string) $googleUser->getEmail()));
        $name = trim(strip_tags((string) $googleUser->getName())) ?: 'Warga Desa';
        $raw = is_array($googleUser->user ?? null) ? $googleUser->user : [];
        $emailVerified = (bool) ($raw['email_verified'] ?? $raw['verified_email'] ?? false);

        if ($googleId === '' || $email === '') {
            return redirect()
                ->route('warga.login')
                ->with('warga_error', 'Data akun Google tidak lengkap. Silakan coba lagi.');
        }

        $warga = WargaUser::where('google_id', $googleId)->first();

        if (! $warga) {
            if (! $emailVerified) {
                return redirect()
                    ->route('warga.login')
                    ->with('warga_error', 'Email pada akun Google Anda belum terverifikasi. Verifikasi email Google Anda terlebih dahulu.');
            }

            $existing = WargaUser::where('email', $email)->first();

            if ($existing) {
                $existing->google_id = $googleId;
                $existing->save();
                $warga = $existing;
            } else {
                $warga = WargaUser::create([
                    'name' => $name,
                    'email' => $email,
                    'google_id' => $googleId,
                    'password' => null,
                ]);
            }
        }

        Auth::guard('warga')->login($warga, true);
        $request->session()->regenerate();

        $intended = (string) $request->session()->pull('url.intended', '');
        $intendedPath = parse_url($intended, PHP_URL_PATH) ?: '';
        if ($intended !== '' && ($intendedPath === '/warga' || str_starts_with($intendedPath, '/warga/'))) {
            return redirect()->to($intended);
        }

        return redirect()->route('warga.riwayat');
    }
}
