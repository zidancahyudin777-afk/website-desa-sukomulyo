<?php

namespace Tests\Feature;

use App\Models\PengaduanWarga;
use App\Models\PermohonanSurat;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class Tahap2aBerkasDanFilterTest extends TestCase
{
    use RefreshDatabase;

    public function test_upload_berkas_esurat_dan_elapor_tersimpan_di_disk_private(): void
    {
        Storage::fake('private');
        Storage::fake('public');

        $this->post(route('esurat.store'), [
            'jenis_surat' => 'sku',
            'nama_lengkap' => 'Siti Aminah',
            'nik' => '6409040101900002',
            'no_hp' => '081234567891',
            'dusun' => 'Dusun II',
            'alamat' => 'RT 03, Dusun II, Desa Sukomulyo',
            'keperluan' => 'Pengajuan kredit usaha mikro di bank daerah.',
            'data_tambahan' => [
                'nama_usaha' => 'Warung Berkah',
                'jenis_usaha' => 'Perdagangan / Warung',
                'lokasi_usaha' => 'RT 03 Dusun II',
            ],
            'ktp' => UploadedFile::fake()->image('ktp-asli-klien.jpg', 600, 400),
            'kk' => UploadedFile::fake()->create('kk-asli-klien.pdf', 150, 'application/pdf'),
            'persetujuan' => '1',
        ])->assertRedirect(route('esurat.index'))->assertSessionHas('esurat_success');

        $surat = PermohonanSurat::firstOrFail();
        $this->assertNotNull($surat->ktp_path);
        $this->assertNotNull($surat->kk_path);
        $this->assertStringNotContainsString('ktp-asli-klien', $surat->ktp_path);
        $this->assertStringNotContainsString('kk-asli-klien', $surat->kk_path);
        $this->assertStringNotContainsString('http', $surat->ktp_path);
        $this->assertSame('Warung Berkah', $surat->data_tambahan['nama_usaha'] ?? null);

        Storage::disk('private')->assertExists($surat->ktp_path);
        Storage::disk('private')->assertExists($surat->kk_path);
        Storage::disk('public')->assertMissing($surat->ktp_path);
        Storage::disk('public')->assertMissing($surat->kk_path);

        // Upload lampiran opsional E-Lapor
        $this->post(route('elapor.store'), [
            'kategori_laporan' => 'infrastruktur',
            'lokasi' => 'Simpang Dusun III',
            'judul_laporan' => 'Drainase tersumbat saat hujan deras',
            'isi_laporan' => 'Saluran air di depan posyandu tersumbat sampah dan meluap ke jalan.',
            'nama_pelapor' => 'Ahmad',
            'kontak_pelapor' => '081299998888',
            'lampiran' => UploadedFile::fake()->image('foto-jalan.png', 600, 400),
            'persetujuan' => '1',
        ])->assertRedirect(route('elapor.index'))->assertSessionHas('elapor_success');

        $lapor = PengaduanWarga::firstOrFail();
        $this->assertNotNull($lapor->lampiran_path);
        Storage::disk('private')->assertExists($lapor->lampiran_path);
        Storage::disk('public')->assertMissing($lapor->lampiran_path);
    }

    public function test_validasi_mime_dan_ukuran_berkas_ditolak(): void
    {
        Storage::fake('private');

        $this->post(route('esurat.store'), [
            'jenis_surat' => 'umum',
            'nama_lengkap' => 'Warga Uji',
            'nik' => '6409040101900003',
            'no_hp' => '081234567892',
            'dusun' => 'Dusun I',
            'alamat' => 'RT 01 Dusun I',
            'keperluan' => 'Keperluan administrasi surat keterangan umum.',
            'ktp' => UploadedFile::fake()->create('script.php', 10, 'application/x-php'),
            'kk' => UploadedFile::fake()->create('terlalu-besar.pdf', 3000, 'application/pdf'),
            'persetujuan' => '1',
        ])->assertSessionHasErrors(['ktp', 'kk']);
    }

    public function test_otorisasi_unduh_berkas_privat_dan_proteksi_path_traversal(): void
    {
        Storage::fake('private');
        Storage::disk('private')->put('esurat/ktp/test-ktp.pdf', 'dummy-pdf-content');
        Storage::disk('private')->put('elapor/test-lapor.jpg', 'dummy-jpg-content');

        $admin = User::factory()->create(['is_admin' => true]);
        $warga = User::factory()->create(['is_admin' => false]);

        $surat = PermohonanSurat::create([
            'kode_referensi' => 'SRT-20261228-PRIV01',
            'jenis_surat' => 'domisili',
            'nama_lengkap' => 'Pemohon Privat',
            'nik_encrypted' => '6409040101900004',
            'nik_hash' => hash('sha256', '6409040101900004'),
            'no_hp_encrypted' => '081234567893',
            'dusun' => 'Dusun I',
            'alamat' => 'RT 01 Dusun I',
            'keperluan' => 'Domisili tempat tinggal',
            'ktp_path' => 'esurat/ktp/test-ktp.pdf',
            'kk_path' => null,
            'status' => 'menunggu',
            'persetujuan_pada' => now(),
        ]);

        $lapor = PengaduanWarga::create([
            'nomor_tiket' => 'LPR-20261228-PRIV01',
            'kategori_laporan' => 'kebersihan',
            'judul_laporan' => 'Sampah menumpuk',
            'lokasi' => 'Dusun II',
            'isi_laporan' => 'Mohon pengangkutan sampah di dekat lapangan.',
            'lampiran_path' => 'elapor/test-lapor.jpg',
            'nama_pelapor' => 'Warga',
            'kontak_encrypted' => '081234567894',
            'status' => 'diterima',
            'persetujuan_pada' => now(),
        ]);

        $urlKtp = route('admin.berkas.unduh', ['modul' => 'surat', 'id' => $surat->id, 'kolom' => 'ktp']);
        $urlLapor = route('admin.berkas.unduh', ['modul' => 'lapor', 'id' => $lapor->id, 'kolom' => 'lampiran']);

        // (b) Tamu (302 redirect login) dan warga non-admin (403) ditolak
        $this->get($urlKtp)->assertRedirect(route('admin.login'));
        $this->actingAs($warga)->get($urlKtp)->assertForbidden();

        // (a) Admin bisa unduh 200
        $this->actingAs($admin)->get($urlKtp)->assertOk();
        $this->actingAs($admin)->get($urlLapor)->assertOk();

        // Record lama tanpa berkas tampil aman ("Tidak ada berkas")
        $this->actingAs($admin)
            ->get(route('admin.surat.show', $surat))
            ->assertOk()
            ->assertSee('Unduh Berkas KTP')
            ->assertSee('Tidak ada berkas');

        // (c) Path traversal ditolak 403/404
        $suratTraversal = PermohonanSurat::create([
            'kode_referensi' => 'SRT-20261228-TRAV01',
            'jenis_surat' => 'umum',
            'nama_lengkap' => 'Uji Traversal',
            'nik_encrypted' => '6409040101900005',
            'nik_hash' => hash('sha256', '6409040101900005'),
            'no_hp_encrypted' => '081234567895',
            'dusun' => 'Dusun I',
            'alamat' => 'RT 01',
            'keperluan' => 'Uji keamanan path traversal',
            'ktp_path' => '../../.env',
            'status' => 'menunggu',
            'persetujuan_pada' => now(),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.berkas.unduh', ['modul' => 'surat', 'id' => $suratTraversal->id, 'kolom' => 'ktp']))
            ->assertForbidden();

        $this->actingAs($admin)
            ->get('/admin/berkas/surat/' . $surat->id . '/..%2F..%2F.env')
            ->assertNotFound();
    }

    public function test_filter_kategori_jenis_surat_di_admin_tetap_tampilkan_data_lama(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        PermohonanSurat::create([
            'kode_referensi' => 'SRT-FILTER-SKU',
            'jenis_surat' => 'sku',
            'nama_lengkap' => 'Pemohon SKU',
            'nik_encrypted' => '6409040101900010',
            'nik_hash' => hash('sha256', '6409040101900010'),
            'no_hp_encrypted' => '081200000010',
            'dusun' => 'Dusun I',
            'alamat' => 'RT 01',
            'keperluan' => 'Usaha mikro',
            'status' => 'menunggu',
            'persetujuan_pada' => now(),
        ]);

        PermohonanSurat::create([
            'kode_referensi' => 'SRT-FILTER-LAMA',
            'jenis_surat' => 'kategori_lama',
            'nama_lengkap' => 'Pemohon Lama',
            'nik_encrypted' => '6409040101900011',
            'nik_hash' => hash('sha256', '6409040101900011'),
            'no_hp_encrypted' => '081200000011',
            'dusun' => 'Dusun II',
            'alamat' => 'RT 02',
            'keperluan' => 'Data lama sebelum migrasi',
            'status' => 'menunggu',
            'persetujuan_pada' => now(),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.surat.index'))
            ->assertOk()
            ->assertSee('SRT-FILTER-SKU')
            ->assertSee('SRT-FILTER-LAMA');

        $this->actingAs($admin)
            ->get(route('admin.surat.index', ['jenis' => 'sku']))
            ->assertOk()
            ->assertSee('SRT-FILTER-SKU')
            ->assertDontSee('SRT-FILTER-LAMA');

        $this->actingAs($admin)
            ->get(route('admin.surat.index', ['jenis' => 'lainnya']))
            ->assertOk()
            ->assertSee('SRT-FILTER-LAMA')
            ->assertDontSee('SRT-FILTER-SKU');
    }
}
