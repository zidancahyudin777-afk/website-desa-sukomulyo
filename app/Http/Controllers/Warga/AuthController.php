<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\WargaUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('pages.warga.register', [
            'googleEnabled' => GoogleAuthController::isEnabled(),
        ]);
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:150', 'unique:warga_users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.min' => 'Nama lengkap minimal 3 karakter.',
            'name.max' => 'Nama lengkap maksimal 120 karakter.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.max' => 'Alamat email maksimal 150 karakter.',
            'email.unique' => 'Alamat email ini sudah terdaftar.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $warga = WargaUser::create([
            'name' => trim(strip_tags($validated['name'])),
            'email' => strtolower(trim($validated['email'])),
            'password' => $validated['password'],
        ]);

        Auth::guard('warga')->login($warga);
        $request->session()->regenerate();

        return redirect()
            ->route('warga.riwayat')
            ->with('warga_status', 'Pendaftaran berhasil. Selamat datang di layanan warga Desa Sukomulyo.');
    }

    public function showLogin()
    {
        return view('pages.warga.login', [
            'googleEnabled' => GoogleAuthController::isEnabled(),
        ]);
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $email = strtolower(trim($validated['email']));
        $existing = WargaUser::where('email', $email)->first();

        if (! $existing || empty($existing->password)) {
            return back()
                ->withErrors(['email' => 'Email atau kata sandi tidak sesuai.'])
                ->onlyInput('email');
        }

        $credentials = [
            'email' => $email,
            'password' => $validated['password'],
        ];

        if (! Auth::guard('warga')->attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Email atau kata sandi tidak sesuai.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        $intended = (string) $request->session()->pull('url.intended', '');
        $intendedPath = parse_url($intended, PHP_URL_PATH) ?: '';
        if ($intended !== '' && ($intendedPath === '/warga' || str_starts_with($intendedPath, '/warga/'))) {
            return redirect()->to($intended);
        }

        return redirect()->route('warga.riwayat');
    }

    public function logout(Request $request)
    {
        Auth::guard('warga')->logout();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
