<?php

namespace Tests\Feature;

use App\Models\PengaduanWarga;
use App\Models\PermohonanSurat;
use App\Models\User;
use App\Models\WargaUser;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class Tahap3WargaAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_login_logout_warga_dan_redirect_tamu(): void
    {
        // Tamu akses /warga/riwayat -> diarahkan ke warga.login, /admin tetap ke admin.login
        $this->get(route('warga.riwayat'))->assertRedirect(route('warga.login'));
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));

        // Register warga -> otomatis login ke guard warga -> redirect riwayat
        $this->post(route('warga.register.store'), [
            'name' => 'Warga Satu',
            'email' => 'warga1@example.com',
            'password' => 'Rahasia123!',
            'password_confirmation' => 'Rahasia123!',
        ])->assertRedirect(route('warga.riwayat'));

        $this->assertAuthenticated('warga');
        $this->assertGuest('web');

        // Logout warga
        $this->post(route('warga.logout'))->assertRedirect(route('home'));
        $this->assertGuest('warga');

        // Login warga kembali
        $this->post(route('warga.login.attempt'), [
            'email' => 'warga1@example.com',
            'password' => 'Rahasia123!',
        ])->assertRedirect(route('warga.riwayat'));

        $this->assertAuthenticated('warga');
    }

    public function test_warga_id_terisi_otomatis_saat_warga_login_dan_null_saat_tamu_atau_admin(): void
    {
        Storage::fake('private');

        $warga = WargaUser::create([
            'name' => 'Siti Warga',
            'email' => 'siti@example.com',
            'password' => 'Password123!',
        ]);

        // 1. Tamu submit surat & laporan -> warga_id null
        $this->post(route('esurat.store'), [
            'jenis_surat' => 'domisili',
            'nama_lengkap' => 'Tamu Surat',
            'nik' => '6409040101900101',
            'no_hp' => '081200001111',
            'dusun' => 'Dusun I',
            'alamat' => 'RT 01 Dusun I',
            'keperluan' => 'Keperluan tamu tanpa akun.',
            'data_tambahan' => ['status_tinggal' => 'Penduduk Tetap'],
            'ktp' => UploadedFile::fake()->image('ktp1.jpg', 400, 300),
            'kk' => UploadedFile::fake()->create('kk1.pdf', 100, 'application/pdf'),
            'persetujuan' => '1',
        ])->assertRedirect(route('esurat.index'));

        $this->post(route('elapor.store'), [
            'kategori_laporan' => 'kebersihan',
            'lokasi' => 'RT 01',
            'judul_laporan' => 'Laporan tamu tanpa akun',
            'isi_laporan' => 'Isi laporan warga tamu tanpa login akun warga.',
            'kontak_pelapor' => '081200001111',
            'persetujuan' => '1',
        ])->assertRedirect(route('elapor.index'));

        $suratTamu = PermohonanSurat::where('nama_lengkap', 'Tamu Surat')->firstOrFail();
        $laporTamu = PengaduanWarga::where('judul_laporan', 'Laporan tamu tanpa akun')->firstOrFail();
        $this->assertNull($suratTamu->warga_id);
        $this->assertNull($laporTamu->warga_id);

        // 2. Warga login submit surat & laporan -> warga_id = $warga->id
        $this->actingAs($warga, 'warga')->post(route('esurat.store'), [
            'jenis_surat' => 'domisili',
            'nama_lengkap' => 'Siti Warga',
            'nik' => '6409040101900102',
            'no_hp' => '081200002222',
            'dusun' => 'Dusun II',
            'alamat' => 'RT 02 Dusun II',
            'keperluan' => 'Keperluan warga dengan akun terdaftar.',
            'data_tambahan' => ['status_tinggal' => 'Penduduk Tetap'],
            'ktp' => UploadedFile::fake()->image('ktp2.jpg', 400, 300),
            'kk' => UploadedFile::fake()->create('kk2.pdf', 100, 'application/pdf'),
            'persetujuan' => '1',
        ])->assertRedirect(route('esurat.index'));

        $this->actingAs($warga, 'warga')->post(route('elapor.store'), [
            'kategori_laporan' => 'infrastruktur',
            'lokasi' => 'RT 02',
            'judul_laporan' => 'Laporan warga dengan akun',
            'isi_laporan' => 'Isi laporan warga yang sedang login pada guard warga.',
            'kontak_pelapor' => '081200002222',
            'persetujuan' => '1',
        ])->assertRedirect(route('elapor.index'));

        $suratWarga = PermohonanSurat::where('nama_lengkap', 'Siti Warga')->firstOrFail();
        $laporWarga = PengaduanWarga::where('judul_laporan', 'Laporan warga dengan akun')->firstOrFail();
        $this->assertSame($warga->id, $suratWarga->warga_id);
        $this->assertSame($warga->id, $laporWarga->warga_id);
    }

    public function test_isolasi_riwayat_lintas_warga_dan_kompatibilitas_data_lama(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $wargaA = WargaUser::create([
            'name' => 'Warga A',
            'email' => 'wargaa@example.com',
            'password' => 'Password123!',
        ]);
        $wargaB = WargaUser::create([
            'name' => 'Warga B',
            'email' => 'wargab@example.com',
            'password' => 'Password123!',
        ]);

        $suratA = PermohonanSurat::create([
            'warga_id' => $wargaA->id,
            'kode_referensi' => 'SRT-MILIK-A',
            'jenis_surat' => 'domisili',
            'nama_lengkap' => 'Warga A',
            'nik_encrypted' => '6409040101900201',
            'nik_hash' => hash('sha256', '6409040101900201'),
            'no_hp_encrypted' => '081200003331',
            'dusun' => 'Dusun I',
            'alamat' => 'RT 01',
            'keperluan' => 'Surat milik A',
            'ktp_path' => 'esurat/ktp/rahasia-a.pdf',
            'status' => 'menunggu',
            'persetujuan_pada' => now(),
        ]);

        $suratB = PermohonanSurat::create([
            'warga_id' => $wargaB->id,
            'kode_referensi' => 'SRT-MILIK-B',
            'jenis_surat' => 'domisili',
            'nama_lengkap' => 'Warga B',
            'nik_encrypted' => '6409040101900202',
            'nik_hash' => hash('sha256', '6409040101900202'),
            'no_hp_encrypted' => '081200003332',
            'dusun' => 'Dusun II',
            'alamat' => 'RT 02',
            'keperluan' => 'Surat milik B',
            'status' => 'menunggu',
            'persetujuan_pada' => now(),
        ]);

        $suratLama = PermohonanSurat::create([
            'warga_id' => null,
            'kode_referensi' => 'SRT-DATA-LAMA',
            'jenis_surat' => 'umum',
            'nama_lengkap' => 'Pemohon Lama',
            'nik_encrypted' => '6409040101900203',
            'nik_hash' => hash('sha256', '6409040101900203'),
            'no_hp_encrypted' => '081200003333',
            'dusun' => 'Dusun III',
            'alamat' => 'RT 03',
            'keperluan' => 'Data lama tanpa akun',
            'status' => 'selesai',
            'persetujuan_pada' => now(),
        ]);

        $laporB = PengaduanWarga::create([
            'warga_id' => $wargaB->id,
            'nomor_tiket' => 'LPR-MILIK-B',
            'kategori_laporan' => 'keamanan',
            'judul_laporan' => 'Laporan milik B',
            'lokasi' => 'Dusun II',
            'isi_laporan' => 'Isi laporan milik warga B saja.',
            'nama_pelapor' => 'Warga B',
            'kontak_encrypted' => '081200003332',
            'status' => 'diterima',
            'persetujuan_pada' => now(),
        ]);

        // Riwayat Warga A hanya memuat milik A (tidak ada B maupun data lama null)
        $this->actingAs($wargaA, 'warga')
            ->get(route('warga.riwayat'))
            ->assertOk()
            ->assertSee('SRT-MILIK-A')
            ->assertDontSee('SRT-MILIK-B')
            ->assertDontSee('SRT-DATA-LAMA')
            ->assertDontSee('LPR-MILIK-B');

        // Warga A bisa lihat detail miliknya sendiri, tanpa path berkas privat
        $this->actingAs($wargaA, 'warga')
            ->get(route('warga.riwayat.surat', $suratA->id))
            ->assertOk()
            ->assertSee('SRT-MILIK-A')
            ->assertDontSee('rahasia-a.pdf');

        // Lintas pengguna & data lama null ditolak 403
        $this->actingAs($wargaA, 'warga')
            ->get(route('warga.riwayat.surat', $suratB->id))
            ->assertForbidden();
        $this->actingAs($wargaA, 'warga')
            ->get(route('warga.riwayat.surat', $suratLama->id))
            ->assertForbidden();
        $this->actingAs($wargaA, 'warga')
            ->get(route('warga.riwayat.laporan', $laporB->id))
            ->assertForbidden();

        // Data lama (warga_id null) tetap bisa dilacak tamu & diakses admin
        $this->get(route('layanan.status-permohonan', ['kode' => 'SRT-DATA-LAMA']))
            ->assertOk()
            ->assertSee('SRT-DATA-LAMA');

        $this->actingAs($admin, 'web')
            ->get(route('admin.surat.show', $suratLama))
            ->assertOk()
            ->assertSee('SRT-DATA-LAMA');
    }

    public function test_tautan_footer_dan_rate_limit_auth_warga(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee(route('admin.login'), false)
            ->assertDontSee('Login Admin')
            ->assertSee(route('warga.login'), false)
            ->assertSee('Masuk / Daftar Warga');

        $loginMiddleware = Route::getRoutes()->getByName('warga.login.attempt')->gatherMiddleware();
        $registerMiddleware = Route::getRoutes()->getByName('warga.register.store')->gatherMiddleware();

        $this->assertTrue(collect($loginMiddleware)->contains(fn ($m) => str_starts_with($m, 'throttle:')));
        $this->assertTrue(collect($registerMiddleware)->contains(fn ($m) => str_starts_with($m, 'throttle:')));
    }

    public function test_logout_warga_tidak_mengeluarkan_sesi_admin(): void
    {
        $admin = User::factory()->create([
            'is_admin' => true,
            'password' => 'AdminPass123!',
        ]);
        $warga = WargaUser::create([
            'name' => 'Warga Sesi',
            'email' => 'wargasesi@example.com',
            'password' => 'Password123!',
        ]);

        // Login admin pada guard web + login warga pada guard warga dalam sesi yang sama
        $this->post(route('admin.login.attempt'), [
            'email' => $admin->email,
            'password' => 'AdminPass123!',
        ])->assertRedirect(route('admin.dashboard'));

        $this->post(route('warga.login.attempt'), [
            'email' => $warga->email,
            'password' => 'Password123!',
        ])->assertRedirect(route('warga.riwayat'));

        $this->assertAuthenticatedAs($admin, 'web');
        $this->assertAuthenticatedAs($warga, 'warga');

        // Logout warga -> guard warga keluar, guard web (admin) tetap login
        $this->post(route('warga.logout'))->assertRedirect(route('home'));

        $this->assertGuest('warga');
        $this->assertAuthenticatedAs($admin, 'web');
        $this->get(route('admin.dashboard'))->assertOk();
    }
}
