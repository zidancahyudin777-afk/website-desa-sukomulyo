<?php

namespace Tests\Feature;

use App\Models\PengaduanWarga;
use App\Models\PermohonanSurat;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_security_headers_aktif(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Content-Security-Policy');
    }

    public function test_data_nik_dan_kontak_terenkripsi_di_database(): void
    {
        \Illuminate\Support\Facades\Storage::fake('private');

        $nikAsli = '6409040101900099';
        $hpAsli = '081299998888';

        $this->post('/layanan/e-surat', [
            'jenis_surat' => 'domisili',
            'nama_lengkap' => 'Siti Aminah <b>Test</b>',
            'nik' => $nikAsli,
            'no_hp' => $hpAsli,
            'dusun' => 'Dusun II',
            'alamat' => 'RT 03, Dusun II',
            'keperluan' => 'Keperluan administrasi <script>alert(1)</script> warga.',
            'data_tambahan' => ['status_tinggal' => 'Penduduk Tetap'],
            'ktp' => \Illuminate\Http\UploadedFile::fake()->image('ktp.jpg', 400, 300),
            'kk' => \Illuminate\Http\UploadedFile::fake()->create('kk.pdf', 100, 'application/pdf'),
            'persetujuan' => '1',
        ])->assertRedirect(route('esurat.index'));

        $raw = DB::table('permohonan_surat')->first();
        $this->assertNotNull($raw);
        $this->assertNotSame($nikAsli, $raw->nik_encrypted);
        $this->assertNotSame($hpAsli, $raw->no_hp_encrypted);
        $this->assertStringNotContainsString('<script>', $raw->keperluan);
        $this->assertStringNotContainsString('<b>', $raw->nama_lengkap);

        $model = PermohonanSurat::first();
        $this->assertSame($nikAsli, $model->nik_encrypted);
        $this->assertSame('6409********0099', $model->maskedNik());
    }

    public function test_honeypot_memblokir_bot(): void
    {
        $this->post('/layanan/e-surat', [
            'website_url' => 'https://spam.example.com',
            'jenis_surat' => 'domisili',
            'nama_lengkap' => 'Bot Spam',
            'nik' => '6409040101900001',
            'no_hp' => '081234567890',
            'dusun' => 'Dusun I',
            'alamat' => 'RT 01',
            'keperluan' => 'Testing spam bot submission.',
        ])->assertStatus(422);

        $this->assertSame(0, PermohonanSurat::count());
    }

    public function test_proteksi_admin_dan_tindak_lanjut_laporan(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));

        $warga = User::factory()->create([
            'is_admin' => false,
            'password' => Hash::make('PasswordKuat!123'),
        ]);
        $this->actingAs($warga)->get('/admin')->assertForbidden();

        $admin = User::factory()->create([
            'email' => 'admin@sukomulyo.desa.id',
            'password' => Hash::make('AdminSukoMulyo#2026'),
        ]);
        $admin->is_admin = true;
        $admin->save();

        $this->post('/admin/login', [
            'email' => 'admin@sukomulyo.desa.id',
            'password' => 'AdminSukoMulyo#2026',
        ])->assertRedirect(route('admin.dashboard'));

        $this->actingAs($admin)->get('/admin')->assertOk();

        $laporan = PengaduanWarga::create([
            'nomor_tiket' => 'LPR-TEST-0001',
            'kategori_laporan' => 'infrastruktur',
            'judul_laporan' => 'Perbaikan gorong-gorong',
            'lokasi' => 'Dusun III',
            'isi_laporan' => 'Saluran air tersumbat saat hujan deras.',
            'nama_pelapor' => 'Warga Dusun III',
            'kontak_encrypted' => '081234567890',
            'status' => 'diterima',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.pengaduan.update', $laporan), [
                'status' => 'selesai',
                'tanggapan_admin' => 'Sudah dibersihkan oleh tim kerja bakti dusun.',
            ])
            ->assertRedirect();

        $this->get('/layanan/e-lapor/lacak?tiket=LPR-TEST-0001')
            ->assertOk()
            ->assertSee('Selesai')
            ->assertSee('Penanganan laporan telah selesai.')
            ->assertDontSee('Sudah dibersihkan oleh tim kerja bakti dusun.');

        $this->actingAs($admin)
            ->get(route('admin.lapor.show', $laporan))
            ->assertOk()
            ->assertSee('Sudah dibersihkan oleh tim kerja bakti dusun.');
    }
}
