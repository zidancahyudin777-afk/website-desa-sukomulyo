<?php

namespace Tests\Feature;

use App\Models\PengaduanWarga;
use App\Models\PermohonanSurat;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminOperasionalTest extends TestCase
{
    use RefreshDatabase;

    private function buatAdmin(): User
    {
        $user = User::factory()->create([
            'password' => Hash::make('password'),
        ]);
        $user->is_admin = true;
        $user->save();

        return $user;
    }

    public function test_guest_tidak_bisa_akses_surat_lapor_dan_password_admin(): void
    {
        $this->get('/admin/surat')->assertRedirect(route('admin.login'));
        $this->get('/admin/lapor')->assertRedirect(route('admin.login'));
        $this->get('/admin/password')->assertRedirect(route('admin.login'));
        $this->put('/admin/password', [])->assertRedirect(route('admin.login'));
    }

    public function test_admin_bisa_lihat_dashboard_list_detail_dan_update_surat(): void
    {
        $admin = $this->buatAdmin();

        $surat = PermohonanSurat::create([
            'kode_referensi' => 'SRT-20261224-ABCD1234',
            'jenis_surat' => 'domisili',
            'nama_lengkap' => 'Budi Santoso',
            'nik_encrypted' => '6409040101900001',
            'nik_hash' => hash('sha256', '6409040101900001'),
            'no_hp_encrypted' => '081234567890',
            'dusun' => 'Dusun I',
            'alamat' => 'RT 01, Dusun I',
            'keperluan' => 'Administrasi kependudukan warga.',
            'status' => 'menunggu',
        ]);

        $this->actingAs($admin)->get('/admin')
            ->assertOk()
            ->assertSee('Antrean Surat Terbaru')
            ->assertSee('SRT-20261224-ABCD1234');

        $this->actingAs($admin)->get('/admin/surat?status=menunggu&q=Budi')
            ->assertOk()
            ->assertSee('SRT-20261224-ABCD1234');

        $this->actingAs($admin)->get('/admin/surat/' . $surat->id)
            ->assertOk()
            ->assertSee('6409040101900001')
            ->assertSee('081234567890');

        // Ditolak tanpa catatan harus gagal validasi
        $this->actingAs($admin)->patch('/admin/surat/' . $surat->id, [
            'status' => 'ditolak',
            'catatan_petugas' => '',
        ])->assertSessionHasErrors(['catatan_petugas']);

        // Update ke selesai
        $this->actingAs($admin)->patch('/admin/surat/' . $surat->id, [
            'status' => 'selesai',
            'catatan_petugas' => 'Surat siap diambil di kantor desa.',
        ])->assertRedirect();

        $surat->refresh();
        $this->assertSame('selesai', $surat->status);
        $this->assertSame('Surat siap diambil di kantor desa.', $surat->catatan_petugas);
    }

    public function test_admin_bisa_list_detail_dan_update_lapor(): void
    {
        $admin = $this->buatAdmin();

        $lapor = PengaduanWarga::create([
            'nomor_tiket' => 'LPR-20261224-EFGH5678',
            'kategori_laporan' => 'infrastruktur',
            'judul_laporan' => 'Jalan lingkungan berlubang',
            'lokasi' => 'Dusun II RT 03',
            'isi_laporan' => 'Mohon perbaikan jalan berlubang di depan balai.',
            'nama_pelapor' => 'Siti Aminah',
            'kontak_encrypted' => '085211223344',
            'status' => 'diterima',
        ]);

        $this->actingAs($admin)->get('/admin/lapor?status=diterima&q=LPR-20261224')
            ->assertOk()
            ->assertSee('LPR-20261224-EFGH5678');

        $this->actingAs($admin)->get('/admin/lapor/' . $lapor->id)
            ->assertOk()
            ->assertSee('085211223344')
            ->assertSee('Mohon perbaikan jalan berlubang di depan balai.');

        $this->actingAs($admin)->patch('/admin/lapor/' . $lapor->id, [
            'status' => 'diproses',
            'tanggapan_admin' => 'Tim desa sedang meninjau lokasi.',
        ])->assertRedirect();

        $lapor->refresh();
        $this->assertSame('diproses', $lapor->status);
        $this->assertSame('Tim desa sedang meninjau lokasi.', $lapor->tanggapan_admin);
    }

    public function test_admin_bisa_ganti_password_dengan_validasi_current_password(): void
    {
        $admin = $this->buatAdmin();

        // Password lama salah
        $this->actingAs($admin)->put('/admin/password', [
            'current_password' => 'salah-password',
            'password' => 'passwordbaru123',
            'password_confirmation' => 'passwordbaru123',
        ])->assertSessionHasErrors(['current_password']);

        // Password lama benar
        $this->actingAs($admin)->put('/admin/password', [
            'current_password' => 'password',
            'password' => 'passwordbaru123',
            'password_confirmation' => 'passwordbaru123',
        ])->assertRedirect(route('admin.password.edit'))
            ->assertSessionHas('admin_status', 'Password berhasil diubah.');

        $admin->refresh();
        $this->assertTrue(Hash::check('passwordbaru123', $admin->password));
    }

    public function test_tracking_elapor_kode_demo_tidak_ditemukan(): void
    {
        $this->get('/layanan/e-lapor/lacak?tiket=DEMO-LPR-001')
            ->assertOk()
            ->assertSee('Tidak Terdaftar')
            ->assertDontSee('Contoh Laporan Kondisi Lampu Penerangan Jalan');
    }
}
