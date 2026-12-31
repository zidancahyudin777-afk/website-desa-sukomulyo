<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\PermohonanSurat;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AdminPolesTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_admin_tampilkan_nama_lengkap_jenis_surat_baru(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        PermohonanSurat::create([
            'kode_referensi' => 'SRT-DASH-LAHIR',
            'jenis_surat' => 'kelahiran',
            'nama_lengkap' => 'Budi Santoso',
            'nik_encrypted' => '6409040101950001',
            'nik_hash' => hash('sha256', '6409040101950001'),
            'no_hp_encrypted' => '081234567890',
            'dusun' => 'Dusun I',
            'alamat' => 'RT 01 Dusun I',
            'keperluan' => 'Pembuatan akta kelahiran bayi',
            'status' => 'menunggu',
            'persetujuan_pada' => now(),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Surat Keterangan Kelahiran')
            ->assertDontSee('>kelahiran<', false);
    }

    public function test_cetak_surat_tahun_nomor_mengikuti_tahun_tanggal_surat(): void
    {
        Carbon::setTestNow(Carbon::create(2027, 1, 1, 9, 0, 0, 'Asia/Makassar'));

        try {
            $admin = User::factory()->create(['is_admin' => true]);
            $surat = PermohonanSurat::create([
                'kode_referensi' => 'SRT-2027-LAHIR',
                'jenis_surat' => 'kelahiran',
                'nama_lengkap' => 'Siti Aminah',
                'nik_encrypted' => '6409040101950002',
                'nik_hash' => hash('sha256', '6409040101950002'),
                'no_hp_encrypted' => '081234567891',
                'dusun' => 'Dusun II',
                'alamat' => 'RT 02 Dusun II',
                'keperluan' => 'Pengurusan akta kelahiran',
                'status' => 'diproses',
                'persetujuan_pada' => now(),
            ]);

            $this->actingAs($admin)
                ->get(route('admin.surat.cetak', $surat))
                ->assertOk()
                ->assertSee('472.11 / ... / DS-SM / 2027')
                ->assertSee('1 Januari 2027')
                ->assertDontSee('472.11 / ... / DS-SM / 2026');

            // Jika admin menyimpan tanggal surat tahun 2028 tanpa nomor surat khusus, contoh nomor ikut 2028
            $surat->update(['cetak_data' => ['tanggal_surat' => '2028-03-15']]);

            $this->actingAs($admin)
                ->get(route('admin.surat.cetak', $surat))
                ->assertOk()
                ->assertSee('472.11 / ... / DS-SM / 2028')
                ->assertSee('15 Maret 2028');
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_audit_log_label_manusiawi_dan_pagination_bahasa_indonesia(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        foreach (['cetak_surat', 'unduh_berkas', 'update_cetak_surat'] as $aksi) {
            AuditLog::create([
                'user_id' => $admin->id,
                'aksi' => $aksi,
                'ringkasan' => "Uji {$aksi}",
                'ip_address' => '127.0.0.1',
            ]);
        }

        // Tambah hingga 25 baris agar pagination aktif (20 per halaman)
        for ($i = 0; $i < 22; $i++) {
            AuditLog::create([
                'user_id' => $admin->id,
                'aksi' => 'lihat_surat',
                'ringkasan' => "Log #{$i}",
                'ip_address' => '127.0.0.1',
            ]);
        }

        $res = $this->actingAs($admin)->get(route('admin.audit.index'));
        $res->assertOk()
            ->assertSee('Cetak Surat')
            ->assertSee('Unduh Berkas')
            ->assertSee('Ubah Data Cetak Surat')
            ->assertDontSee('>cetak_surat<', false)
            ->assertDontSee('>unduh_berkas<', false)
            ->assertSee('Menampilkan')
            ->assertSee('sampai')
            ->assertSee('dari')
            ->assertSee('hasil')
            ->assertDontSee('Showing')
            ->assertDontSee('results');
    }
}
