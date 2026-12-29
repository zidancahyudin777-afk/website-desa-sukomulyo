<?php

namespace Tests\Feature;

use App\Models\WargaUser;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Contracts\Provider;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Mockery;
use RuntimeException;
use Tests\TestCase;

class Tahap4GoogleAuthTest extends TestCase
{
    use RefreshDatabase;

    private function aktifkanGoogle(): void
    {
        config([
            'services.google.client_id' => 'test-google-client-id',
            'services.google.client_secret' => 'test-google-client-secret',
            'services.google.redirect' => 'https://desasukomulyo.rf.gd/warga/auth/google/callback',
        ]);
    }

    private function mockSocialiteUser(string $id, string $email, string $name, bool $verified = true): void
    {
        $socialiteUser = new SocialiteUser();
        $socialiteUser->id = $id;
        $socialiteUser->email = $email;
        $socialiteUser->name = $name;
        $socialiteUser->user = ['email_verified' => $verified];

        $provider = Mockery::mock(Provider::class);
        $provider->shouldReceive('user')->once()->andReturn($socialiteUser);

        Socialite::shouldReceive('driver')->with('google')->once()->andReturn($provider);
    }

    public function test_feature_toggle_tombol_google_dan_tidak_ada_link_login_admin_di_publik(): void
    {
        // 4A: Footer publik tidak memuat tautan Login Admin, tapi /admin/login tetap dapat diakses langsung
        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('Login Admin')
            ->assertDontSee(route('admin.login'), false);
        $this->get(route('admin.login'))->assertOk();

        // 4B: Saat client_id / client_secret kosong -> tombol Google disembunyikan & akses redirect aman (bukan 500)
        config(['services.google.client_id' => null, 'services.google.client_secret' => null]);
        $this->get(route('warga.login'))->assertOk()->assertDontSee('Masuk dengan Google');
        $this->get(route('warga.register'))->assertOk()->assertDontSee('Masuk dengan Google');
        $this->get(route('warga.auth.google.redirect'))
            ->assertRedirect(route('warga.login'))
            ->assertSessionHas('warga_error', 'Login Google belum tersedia.');
        $this->get(route('warga.auth.google.callback'))
            ->assertRedirect(route('warga.login'))
            ->assertSessionHas('warga_error', 'Login Google belum tersedia.');

        // Saat client_id & client_secret terisi -> tombol Google tampil
        $this->aktifkanGoogle();
        $this->get(route('warga.login'))
            ->assertOk()
            ->assertSee('Masuk dengan Google')
            ->assertSee(route('warga.auth.google.redirect'), false);
        $this->get(route('warga.register'))
            ->assertOk()
            ->assertSee('Masuk dengan Google');
    }

    public function test_google_callback_membuat_warga_baru_dan_login_lokal_password_null_tidak_crash(): void
    {
        $this->aktifkanGoogle();
        $this->mockSocialiteUser('google-uid-001', 'baru@example.com', 'Warga Google Baru', true);

        $this->get(route('warga.auth.google.callback'))
            ->assertRedirect(route('warga.riwayat'));

        $this->assertAuthenticated('warga');
        $warga = WargaUser::where('email', 'baru@example.com')->firstOrFail();
        $this->assertSame('google-uid-001', $warga->google_id);
        $this->assertNull($warga->password);

        // Logout lalu coba login lokal dengan password -> tidak crash, ditolak rapi
        $this->post(route('warga.logout'));
        $this->post(route('warga.login.attempt'), [
            'email' => 'baru@example.com',
            'password' => 'sembarang123',
        ])->assertSessionHasErrors(['email']);
        $this->assertGuest('warga');
    }

    public function test_google_callback_login_google_id_existing(): void
    {
        $this->aktifkanGoogle();
        $warga = WargaUser::create([
            'name' => 'Warga Lama Google',
            'email' => 'lama@example.com',
            'google_id' => 'google-uid-002',
            'password' => null,
        ]);

        $this->mockSocialiteUser('google-uid-002', 'lama@example.com', 'Warga Lama Google', true);

        $this->get(route('warga.auth.google.callback'))
            ->assertRedirect(route('warga.riwayat'));

        $this->assertAuthenticatedAs($warga, 'warga');
    }

    public function test_google_callback_menautkan_email_existing_terverifikasi_dan_password_lokal_tetap_jalan(): void
    {
        $this->aktifkanGoogle();
        $warga = WargaUser::create([
            'name' => 'Warga Lokal',
            'email' => 'lokal@example.com',
            'password' => 'RahasiaLokal123!',
        ]);

        $this->mockSocialiteUser('google-uid-003', 'lokal@example.com', 'Warga Lokal', true);

        $this->get(route('warga.auth.google.callback'))
            ->assertRedirect(route('warga.riwayat'));

        $warga->refresh();
        $this->assertSame('google-uid-003', $warga->google_id);
        $this->assertAuthenticatedAs($warga, 'warga');

        // Logout dan pastikan login dengan password lokal masih tetap berfungsi
        $this->post(route('warga.logout'));
        $this->post(route('warga.login.attempt'), [
            'email' => 'lokal@example.com',
            'password' => 'RahasiaLokal123!',
        ])->assertRedirect(route('warga.riwayat'));
        $this->assertAuthenticatedAs($warga, 'warga');
    }

    public function test_google_callback_menolak_email_belum_terverifikasi_dan_tangani_cancel_error(): void
    {
        $this->aktifkanGoogle();

        // 1. Email belum terverifikasi -> ditolak, tidak ditautkan/dibuat
        $existing = WargaUser::create([
            'name' => 'Akun Aman',
            'email' => 'aman@example.com',
            'password' => 'Rahasia123!',
        ]);

        $this->mockSocialiteUser('google-uid-unverified', 'aman@example.com', 'Penyerang', false);

        $this->get(route('warga.auth.google.callback'))
            ->assertRedirect(route('warga.login'))
            ->assertSessionHas('warga_error');

        $existing->refresh();
        $this->assertNull($existing->google_id);
        $this->assertGuest('warga');

        // 2. Cancel dari Google (?error=access_denied)
        $this->get(route('warga.auth.google.callback', ['error' => 'access_denied']))
            ->assertRedirect(route('warga.login'))
            ->assertSessionHas('warga_error');

        // 3. Exception / network error dari Socialite
        $provider = Mockery::mock(Provider::class);
        $provider->shouldReceive('user')->once()->andThrow(new RuntimeException('Network timeout'));
        Socialite::shouldReceive('driver')->with('google')->once()->andReturn($provider);

        $this->get(route('warga.auth.google.callback'))
            ->assertRedirect(route('warga.login'))
            ->assertSessionHas('warga_error');
        $this->assertGuest('warga');
    }
}
