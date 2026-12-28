<?php

namespace Tests\Feature;

use App\Models\PengaduanWarga;
use App\Models\PermohonanSurat;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class Tahap2bCetakWaSalinTest extends TestCase
{
    use RefreshDatabase;

    private function buatSuratContoh(array $override = []): PermohonanSurat
    {
        return PermohonanSurat::create(array_merge([
            'kode_referensi' => 'SRT-20261228-CTK001',
            'jenis_surat' => 'sku',
            'nama_lengkap' => 'Rudi Hartono',
            'nik_encrypted' => '6409040101900077',
            'nik_hash' => hash('sha256', '6409040101900077'),
            'no_hp_encrypted' => '081234567877',
            'dusun' => 'Dusun I',
            'alamat' => 'RT 04, Dusun I, Desa Sukomulyo',
            'keperluan' => 'Pengajuan izin usaha mikro warga.',
            'ktp_path' => 'esurat/ktp/rahasia-ktp.pdf',
            'kk_path' => 'esurat/kk/rahasia-kk.pdf',
            'data_tambahan' => [
                'nama_usaha' => 'Toko Tani Makmur',
                'jenis_usaha' => 'Perdagangan / Warung',
                'lokasi_usaha' => 'RT 04 Dusun I',
            ],
            'cetak_data' => null,
            'status' => 'diproses',
            'persetujuan_pada' => now(),
        ], $override));
    }

    public function test_otorisasi_edit_simpan_dan_cetak_surat(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $warga = User::factory()->create(['is_admin' => false]);
        $surat = $this->buatSuratContoh();

        $urlSimpan = route('admin.surat.cetak-data.update', $surat);
        $urlCetak = route('admin.surat.cetak', $surat);

        // Tamu ditolak (302 redirect login)
        $this->get($urlCetak)->assertRedirect(route('admin.login'));
        $this->patch($urlSimpan, [])->assertRedirect(route('admin.login'));

        // Warga biasa ditolak (403)
        $this->actingAs($warga)->get($urlCetak)->assertForbidden();
        $this->actingAs($warga)->patch($urlSimpan, [])->assertForbidden();

        // Record lama (cetak_data = null) tetap bisa dibuka & dicetak dengan fallback default config
        $this->actingAs($admin)
            ->get($urlCetak)
            ->assertOk()
            ->assertSee('SURAT KETERANGAN USAHA')
            ->assertSee('Rudi Hartono')
            ->assertSee('Toko Tani Makmur')
            ->assertDontSee('rahasia-ktp.pdf')
            ->assertDontSee('rahasia-kk.pdf');

        // Key tak dikenal harus ditolak
        $this->actingAs($admin)
            ->patch($urlSimpan, [
                'cetak' => [
                    'nomor_surat' => '503/01/DS-SM/2026',
                    'key_ilegal' => 'hack',
                ],
            ])
            ->assertSessionHasErrors(['cetak']);
    }

    public function test_simpan_cetak_data_dan_escape_xss_di_halaman_cetak(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $surat = $this->buatSuratContoh();
        $xssPayload = '<script>alert("xss")</script>';

        $this->actingAs($admin)
            ->patch(route('admin.surat.cetak-data.update', $surat), [
                'cetak' => [
                    'nomor_surat' => '503 / 099 / DS-SM / 2026',
                    'tanggal_surat' => '2026-12-28',
                    'redaksi_pembuka' => 'Pembuka resmi ' . $xssPayload,
                    'keperluan' => 'Keperluan usaha ' . $xssPayload,
                    'redaksi_penutup' => 'Penutup resmi.',
                    'jabatan_penandatangan' => 'Kepala Desa Sukomulyo',
                    'nama_penandatangan' => 'Mustain B., S.Pd.I',
                ],
            ])
            ->assertRedirect()
            ->assertSessionHas('admin_status');

        $surat->refresh();
        $this->assertSame('503 / 099 / DS-SM / 2026', $surat->cetak_data['nomor_surat'] ?? null);

        $response = $this->actingAs($admin)->get(route('admin.surat.cetak', $surat));
        $response->assertOk()
            ->assertSee('503 / 099 / DS-SM / 2026')
            ->assertSee('28 Desember 2026')
            ->assertDontSee($xssPayload, false)
            ->assertSee('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;', false);
    }

    public function test_tombol_whatsapp_dan_tombol_salin_di_esurat_elapor_dan_lacak(): void
    {
        Storage::fake('private');

        // 1. Saat ADMIN_WHATSAPP kosong -> tombol WA tidak muncul, tombol Salin tetap muncul
        config(['surat.admin_whatsapp' => null]);

        $this->post(route('esurat.store'), [
            'jenis_surat' => 'domisili',
            'nama_lengkap' => 'Warga Rahasia',
            'nik' => '6409040101900088',
            'no_hp' => '081234567888',
            'dusun' => 'Dusun I',
            'alamat' => 'Jl. Rahasia No. 99',
            'keperluan' => 'Keperluan domisili administrasi warga.',
            'data_tambahan' => ['status_tinggal' => 'Penduduk Tetap'],
            'ktp' => UploadedFile::fake()->image('ktp.jpg', 400, 300),
            'kk' => UploadedFile::fake()->create('kk.pdf', 100, 'application/pdf'),
            'persetujuan' => '1',
        ])->assertRedirect(route('esurat.index'));

        $kodeSurat = session('esurat_success')['kode'];

        $this->get(route('esurat.index'))
            ->assertOk()
            ->assertDontSee('https://wa.me/', false)
            ->assertSee('data-copy-text="' . $kodeSurat . '"', false)
            ->assertSee('aria-label="Salin kode referensi ' . $kodeSurat . '"', false);

        // 2. Saat ADMIN_WHATSAPP terisi -> tombol WA muncul tanpa data pribadi (NIK/alamat/nama)
        config(['surat.admin_whatsapp' => '081234567890']);

        $resWa = $this->withSession([
            'esurat_success' => [
                'kode' => $kodeSurat,
                'jenis_surat' => 'Surat Keterangan Domisili',
                'nama_lengkap' => 'Warga Rahasia',
                'dusun' => 'Dusun I',
                'waktu' => '28/12/2026 19:00 WITA',
            ],
        ])->get(route('esurat.index'));

        $resWa->assertOk()
            ->assertSee('https://wa.me/6281234567890?text=', false)
            ->assertSee('target="_blank" rel="noopener"', false);

        // Pastikan link wa.me tidak membawa NIK/alamat/nama lengkap
        preg_match('/https:\/\/wa\.me\/6281234567890\?text=[^"]+/', $resWa->getContent(), $matches);
        $this->assertNotEmpty($matches);
        $decodedWa = urldecode($matches[0]);
        $this->assertStringContainsString($kodeSurat, $decodedWa);
        $this->assertStringNotContainsString('6409040101900088', $decodedWa);
        $this->assertStringNotContainsString('Jl. Rahasia No. 99', $decodedWa);
        $this->assertStringNotContainsString('Warga Rahasia', $decodedWa);

        // 3. Tombol Salin di halaman lacak surat & lacak tiket E-Lapor
        $this->get(route('layanan.status-permohonan', ['kode' => $kodeSurat]))
            ->assertOk()
            ->assertSee('data-copy-text="' . $kodeSurat . '"', false);

        $lapor = PengaduanWarga::create([
            'nomor_tiket' => 'LPR-20261228-COPY01',
            'kategori_laporan' => 'infrastruktur',
            'judul_laporan' => 'Jalan berlubang',
            'lokasi' => 'Dusun II',
            'isi_laporan' => 'Mohon perbaikan jalan berlubang di simpang dua.',
            'nama_pelapor' => 'Warga',
            'kontak_encrypted' => '081234567899',
            'status' => 'diterima',
            'persetujuan_pada' => now(),
        ]);

        $this->withSession([
            'elapor_success' => [
                'tiket' => $lapor->nomor_tiket,
                'judul' => $lapor->judul_laporan,
                'kategori' => 'Infrastruktur & Jalan Lingkungan',
            ],
        ])->get(route('elapor.index'))
            ->assertOk()
            ->assertSee('https://wa.me/6281234567890?text=', false)
            ->assertSee('data-copy-text="' . $lapor->nomor_tiket . '"', false);

        $this->get(route('elapor.tracking', ['tiket' => $lapor->nomor_tiket]))
            ->assertOk()
            ->assertSee('data-copy-text="' . $lapor->nomor_tiket . '"', false);
    }
}
