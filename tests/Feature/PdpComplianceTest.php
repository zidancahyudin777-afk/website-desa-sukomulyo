<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\PengaduanWarga;
use App\Models\PermohonanSurat;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PdpComplianceTest extends TestCase
{
    use RefreshDatabase;

    private function buatAdmin(): User
    {
        $user = new User([
            'name' => 'Admin PDP',
            'email' => 'admin.pdp@desa.test',
            'password' => Hash::make('password123'),
        ]);
        $user->email_verified_at = now();
        $user->is_admin = true;
        $user->save();

        return $user;
    }

    public function test_halaman_kebijakan_privasi_ok(): void
    {
        $this->get('/kebijakan-privasi')
            ->assertOk()
            ->assertSee('Kebijakan Privasi')
            ->assertSee('UU PDP');
    }

    public function test_submit_esurat_tanpa_persetujuan_gagal_validasi(): void
    {
        $this->post('/layanan/e-surat', [
            'jenis_surat' => 'domisili',
            'nama_lengkap' => 'Budi Santoso',
            'nik' => '6409040101900001',
            'no_hp' => '081234567890',
            'dusun' => 'Dusun I',
            'alamat' => 'RT 01, Dusun I',
            'keperluan' => 'Pengurusan administrasi kependudukan.',
        ])->assertSessionHasErrors(['persetujuan']);

        $this->assertSame(0, PermohonanSurat::count());
    }

    public function test_submit_esurat_dengan_persetujuan_tersimpan_beserta_timestamp(): void
    {
        \Illuminate\Support\Facades\Storage::fake('private');

        $this->post('/layanan/e-surat', [
            'jenis_surat' => 'domisili',
            'nama_lengkap' => 'Budi Santoso',
            'nik' => '6409040101900001',
            'no_hp' => '081234567890',
            'dusun' => 'Dusun I',
            'alamat' => 'RT 01, Dusun I',
            'keperluan' => 'Pengurusan administrasi kependudukan.',
            'data_tambahan' => ['status_tinggal' => 'Penduduk Tetap'],
            'ktp' => \Illuminate\Http\UploadedFile::fake()->image('ktp.jpg', 400, 300),
            'kk' => \Illuminate\Http\UploadedFile::fake()->create('kk.pdf', 100, 'application/pdf'),
            'persetujuan' => '1',
        ])->assertRedirect(route('esurat.index'))
            ->assertSessionHas('esurat_success');

        $surat = PermohonanSurat::firstOrFail();
        $this->assertNotNull($surat->persetujuan_pada);
    }

    public function test_guest_tidak_bisa_akses_audit_log_dan_admin_buka_surat_tercatat(): void
    {
        $this->get('/admin/audit-log')->assertRedirect(route('admin.login'));

        $admin = $this->buatAdmin();
        $surat = PermohonanSurat::create([
            'kode_referensi' => 'SRT-20261224-PDP00001',
            'jenis_surat' => 'domisili',
            'nama_lengkap' => 'Warga Uji',
            'nik_encrypted' => '6409040101900001',
            'nik_hash' => hash('sha256', '6409040101900001'),
            'no_hp_encrypted' => '081234567890',
            'dusun' => 'Dusun I',
            'alamat' => 'RT 01',
            'keperluan' => 'Keperluan administrasi.',
            'status' => 'menunggu',
            'persetujuan_pada' => now(),
        ]);

        $this->actingAs($admin)
            ->get('/admin/surat/' . $surat->id)
            ->assertOk();

        $log = AuditLog::where('aksi', 'lihat_surat')->first();
        $this->assertNotNull($log);
        $this->assertSame($admin->id, $log->user_id);
        $this->assertSame(PermohonanSurat::class, $log->model_type);
        $this->assertSame($surat->id, $log->model_id);
        $this->assertStringNotContainsString('6409040101900001', (string) $log->ringkasan);

        $this->actingAs($admin)
            ->get('/admin/audit-log')
            ->assertOk()
            ->assertSee('SRT-20261224-PDP00001');
    }

    public function test_command_pdp_bersihkan_dry_run_dan_anonimisasi_berjalan(): void
    {
        $suratLama = PermohonanSurat::create([
            'kode_referensi' => 'SRT-20250101-OLD00001',
            'jenis_surat' => 'domisili',
            'nama_lengkap' => 'Warga Lama',
            'nik_encrypted' => '6409040101900002',
            'nik_hash' => hash('sha256', '6409040101900002'),
            'no_hp_encrypted' => '081200000001',
            'dusun' => 'Dusun I',
            'alamat' => 'RT 02',
            'keperluan' => 'Keperluan lama.',
            'status' => 'selesai',
            'persetujuan_pada' => now()->subDays(400),
        ]);
        $suratLama->timestamps = false;
        $suratLama->updated_at = now()->subDays(400);
        $suratLama->save();

        $this->artisan('pdp:bersihkan', ['--hari' => 365, '--dry-run' => true])
            ->assertSuccessful();

        $suratLama->refresh();
        $this->assertSame('Warga Lama', $suratLama->nama_lengkap);

        $this->artisan('pdp:bersihkan', ['--hari' => 365])
            ->assertSuccessful();

        $suratLama->refresh();
        $this->assertSame('Warga (anonim)', $suratLama->nama_lengkap);
        $this->assertNull($suratLama->getRawOriginal('nik_encrypted'));
        $this->assertNull($suratLama->getRawOriginal('no_hp_encrypted'));
        $this->assertNull($suratLama->nik_hash);
    }
}
