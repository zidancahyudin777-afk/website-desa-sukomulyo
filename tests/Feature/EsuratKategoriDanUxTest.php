<?php

namespace Tests\Feature;

use App\Models\PermohonanSurat;
use App\Models\User;
use App\Models\WargaUser;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EsuratKategoriDanUxTest extends TestCase
{
    use RefreshDatabase;

    public function test_seluruh_24_jenis_surat_terkelompok_dalam_5_kategori_tanpa_hilang_atau_dobel(): void
    {
        $kategoriMap = config('surat.kategori', []);
        $this->assertSame(
            ['umum', 'kependudukan', 'pernikahan', 'pertanahan', 'lainnya'],
            array_keys($kategoriMap)
        );

        $jenis = config('surat.jenis', []);
        $this->assertCount(24, $jenis);

        $terpetakan = [];
        foreach ($jenis as $slug => $item) {
            $kat = $item['kategori'] ?? null;
            $this->assertArrayHasKey($kat, $kategoriMap, "Jenis {$slug} harus memiliki kategori valid");
            $this->assertNotContains($slug, $terpetakan, "Jenis {$slug} tidak boleh duplikat");
            $terpetakan[] = $slug;
        }

        $this->assertCount(24, $terpetakan);
    }

    public function test_dropdown_esurat_beranda_persyaratan_dan_filter_admin_memakai_5_kategori(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        // 1. Halaman E-Surat: optgroup 5 kategori, panel syarat samping (>=900px), alur 4 langkah, tab cek kode, & aksesibilitas hamburger
        $esurat = $this->get(route('esurat.index'));
        $esurat->assertOk()
            ->assertSee('class="esurat-split-grid"', false)
            ->assertSee('class="esurat-split-main reveal"', false)
            ->assertSee('class="esurat-split-aside reveal"', false)
            ->assertSee('esurat-syarat-mobile-only', false)
            ->assertSee('aria-controls="mainNavbarCollapse"', false)
            ->assertSee('aria-expanded="false"', false)
            ->assertSee('aria-label="Buka menu navigasi"', false)
            ->assertDontSee('navbar-expand-lg', false)
            ->assertSee('<optgroup label="Umum">', false)
            ->assertSee('<optgroup label="Kependudukan">', false)
            ->assertSee('<optgroup label="Pernikahan">', false)
            ->assertSee('<optgroup label="Pertanahan">', false)
            ->assertSee('<optgroup label="Lainnya">', false)
            ->assertSee('id="esurat-syarat-sidebar"', false)
            ->assertSee('Berkas Diunggah Digital')
            ->assertSee('Berkas Dibawa Fisik ke Kantor Desa')
            ->assertSee('Isi Form dan Pilih Jenis Surat')
            ->assertSee('Kirim Pengajuan Digital')
            ->assertSee('Verifikasi Berkas dan Pencetakan')
            ->assertSee('Pengambilan Surat Fisik')
            ->assertSee('Cek Kode Referensi / Lacak Status')
            ->assertSee('Kategori: Umum')
            ->assertSee('Kategori: Kependudukan')
            ->assertSee('Kategori: Pernikahan')
            ->assertSee('Kategori: Pertanahan')
            ->assertSee('Kategori: Lainnya')
            ->assertDontSee('Login Admin');

        // 2. Beranda: ringkas berkelompok 5 kategori
        $home = $this->get(route('home'));
        $home->assertOk()
            ->assertSee('Umum (12 jenis)')
            ->assertSee('Kependudukan (6 jenis)')
            ->assertSee('Pernikahan (4 jenis)')
            ->assertSee('Pertanahan (1 jenis)')
            ->assertSee('Lainnya (1 jenis)')
            ->assertDontSee('Login Admin');

        // 3. Admin filter jenis surat memakai optgroup 5 kategori yang sama
        $adminIndex = $this->actingAs($admin, 'web')->get(route('admin.surat.index'));
        $adminIndex->assertOk()
            ->assertSee('<optgroup label="Umum">', false)
            ->assertSee('<optgroup label="Kependudukan">', false)
            ->assertSee('<optgroup label="Pernikahan">', false)
            ->assertSee('<optgroup label="Pertanahan">', false)
            ->assertSee('<optgroup label="Lainnya">', false);
    }

    public function test_popup_sukses_esurat_timeline_lacak_tanpa_nik_hp_dan_lacak_elapor(): void
    {
        Storage::fake('private');
        config(['surat.admin_whatsapp' => '6281517923684']);

        $response = $this->followingRedirects()->post(route('esurat.store'), [
            'jenis_surat' => 'domisili',
            'nama_lengkap' => 'Siti Aminah',
            'nik' => '6409045505920007',
            'no_hp' => '081345678912',
            'dusun' => 'Dusun III',
            'alamat' => 'RT 04, Dusun III, Desa Sukomulyo',
            'keperluan' => 'Keperluan pendaftaran sekolah anak di Kecamatan Sepaku.',
            'data_tambahan' => ['status_tinggal' => 'Penduduk Tetap'],
            'ktp' => UploadedFile::fake()->image('ktp.jpg', 400, 300),
            'kk' => UploadedFile::fake()->create('kk.pdf', 80, 'application/pdf'),
            'persetujuan' => '1',
        ]);

        $surat = PermohonanSurat::latest('id')->firstOrFail();

        // Kotak sukses tampil kode referensi besar, peringatan simpan kode, berkas fisik, tombol salin, tombol WA, dan tombol lacak
        $response->assertOk()
            ->assertSee('id="esurat-kode-besar"', false)
            ->assertSee($surat->kode_referensi)
            ->assertSee('Apabila kode hilang, silakan hubungi atau datang langsung ke Kantor Desa Sukomulyo')
            ->assertSee('id="esurat-success-fisik"', false)
            ->assertSee('id="esurat-ringkasan-fisik"', false)
            ->assertSee('Salin Kode')
            ->assertSee('Konfirmasi via WhatsApp')
            ->assertSee('Lacak Status Permohonan');

        // Prefill WA hanya kode & tautan lacak (tanpa nama lengkap, NIK, HP, alamat)
        preg_match('/https:\/\/wa\.me\/6281517923684\?text=[^"]+/', $response->getContent(), $waMatches);
        $this->assertNotEmpty($waMatches);
        $decodedWa = urldecode($waMatches[0]);
        $this->assertStringContainsString($surat->kode_referensi, $decodedWa);
        $this->assertStringContainsString(route('layanan.status-permohonan', ['kode' => $surat->kode_referensi]), $decodedWa);
        $this->assertStringNotContainsString('Siti Aminah', $decodedWa);
        $this->assertStringNotContainsString('6409045505920007', $decodedWa);
        $this->assertStringNotContainsString('081345678912', $decodedWa);
        $this->assertStringNotContainsString('RT 04, Dusun III', $decodedWa);

        // Tambah catatan internal petugas, pastikan TIDAK bocor ke tamu
        $surat->update(['catatan_petugas' => 'Catatan internal rahasia petugas RT 04']);

        // Halaman lacak tampil timeline 4 tahap, nama tersamar, noindex/nofollow, tanpa data sensitif
        $tracking = $this->get(route('layanan.status-permohonan', ['kode' => $surat->kode_referensi]));
        $tracking->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertSee('<meta name="robots" content="noindex, nofollow">', false)
            ->assertSee('Timeline Status Permohonan')
            ->assertSee('Permohonan Masuk')
            ->assertSee('Verifikasi Berkas')
            ->assertSee('Diproses &amp; Dicetak', false)
            ->assertSee('Selesai &amp; Siap Diambil', false)
            ->assertSee('S*** A*****')
            ->assertDontSee('Siti Aminah')
            ->assertDontSee('6409045505920007')
            ->assertDontSee('081345678912')
            ->assertDontSee('RT 04, Dusun III')
            ->assertDontSee('Catatan internal rahasia petugas RT 04')
            ->assertDontSee('esurat/ktp/')
            ->assertDontSee('Login Admin');

        // Halaman E-Lapor memiliki kotak Lacak Tiket Laporan Pengaduan yang jelas
        $elapor = $this->get(route('elapor.index'));
        $elapor->assertOk()
            ->assertSee('Lacak Tiket Laporan Pengaduan')
            ->assertSee('id="tiket_cepat"', false)
            ->assertDontSee('Login Admin');
    }

    public function test_privasi_lacak_elapor_dan_rate_limit_ketat_per_kode(): void
    {
        $lapor = \App\Models\PengaduanWarga::create([
            'nomor_tiket' => 'LPR-20270102-PRIV01',
            'kategori_laporan' => 'infrastruktur',
            'judul_laporan' => 'Judul sensitif pribadi',
            'lokasi' => 'Jl. Rahasia RT 09 Dusun II',
            'isi_laporan' => 'Isi laporan sensitif yang tidak boleh tampil ke tamu publik.',
            'nama_pelapor' => 'Andi Pratama',
            'kontak_encrypted' => '081299998888',
            'lampiran_path' => 'elapor/rahasia-uuid.pdf',
            'status' => 'diproses',
            'tanggapan_admin' => 'Catatan internal admin rahasia',
            'persetujuan_pada' => now('Asia/Makassar'),
        ]);

        $res = $this->withServerVariables(['REMOTE_ADDR' => '10.99.0.1'])
            ->get(route('elapor.tracking', ['tiket' => $lapor->nomor_tiket]));

        $res->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertSee('<meta name="robots" content="noindex, nofollow">', false)
            ->assertSee('LPR-20270102-PRIV01')
            ->assertSee('Infrastruktur &amp; Jalan Lingkungan', false)
            ->assertSee('A*** P******')
            ->assertSee('Sedang Diproses')
            ->assertDontSee('Andi Pratama')
            ->assertDontSee('Judul sensitif pribadi')
            ->assertDontSee('Jl. Rahasia RT 09')
            ->assertDontSee('Isi laporan sensitif')
            ->assertDontSee('081299998888')
            ->assertDontSee('Catatan internal admin rahasia')
            ->assertDontSee('elapor/rahasia-uuid.pdf');

        // Rate limit ketat per kode (maks 5 kali/menit untuk kode yang sama dari IP sama -> ke-6 ditolak 429)
        for ($i = 0; $i < 4; $i++) {
            $this->withServerVariables(['REMOTE_ADDR' => '10.99.0.1'])
                ->get(route('elapor.tracking', ['tiket' => $lapor->nomor_tiket]))
                ->assertOk();
        }

        $this->withServerVariables(['REMOTE_ADDR' => '10.99.0.1'])
            ->get(route('elapor.tracking', ['tiket' => $lapor->nomor_tiket]))
            ->assertStatus(429)
            ->assertSee('Terlalu banyak percobaan pelacakan');
    }

    public function test_jam_pengajuan_memakai_asia_makassar_wita_tidak_selisih_7_jam_di_publik_dan_admin(): void
    {
        Storage::fake('private');

        $this->assertSame('Asia/Makassar', config('app.timezone'));

        // Set waktu tepat pukul 14:30 WITA (Asia/Makassar)
        // Jika ada bug selisih 7 jam akan muncul 07:30 atau 21:30; jika UTC akan muncul 06:30
        Carbon::setTestNow(Carbon::create(2027, 1, 2, 14, 30, 0, 'Asia/Makassar'));

        try {
            $admin = User::factory()->create(['is_admin' => true]);
            $warga = WargaUser::create([
                'name' => 'Rudi Warga',
                'email' => 'rudi.warga@example.test',
                'password' => 'Password123!',
            ]);

            $submit = $this->actingAs($warga, 'warga')
                ->followingRedirects()
                ->post(route('esurat.store'), [
                    'jenis_surat' => 'domisili',
                    'nama_lengkap' => 'Rudi Hartono',
                    'nik' => '6409040101900008',
                    'no_hp' => '081234560008',
                    'dusun' => 'Dusun I',
                    'alamat' => 'RT 01, Dusun I, Desa Sukomulyo',
                    'keperluan' => 'Pengujian zona waktu WITA pengajuan E-Surat warga.',
                    'data_tambahan' => ['status_tinggal' => 'Penduduk Tetap'],
                    'ktp' => UploadedFile::fake()->image('ktp.jpg', 400, 300),
                    'kk' => UploadedFile::fake()->create('kk.pdf', 80, 'application/pdf'),
                    'persetujuan' => '1',
                ]);

            $surat = PermohonanSurat::latest('id')->firstOrFail();

            // 1. Tampilan sukses E-Surat
            $submit->assertOk()
                ->assertSee('02/01/2027 14:30 WITA')
                ->assertDontSee('02/01/2027 07:30')
                ->assertDontSee('02/01/2027 06:30');

            // 2. Tampilan lacak publik
            $this->get(route('layanan.status-permohonan', ['kode' => $surat->kode_referensi]))
                ->assertOk()
                ->assertSee('02/01/2027 14:30 WITA')
                ->assertDontSee('02/01/2027 07:30');

            // 3. Tampilan riwayat & detail warga
            $this->actingAs($warga, 'warga')
                ->get(route('warga.riwayat'))
                ->assertOk()
                ->assertSee('02/01/2027 14:30 WITA');

            $this->actingAs($warga, 'warga')
                ->get(route('warga.riwayat.surat', $surat->id))
                ->assertOk()
                ->assertSee('02/01/2027 14:30 WITA');

            // 4. Tampilan admin (dashboard, daftar surat, detail surat)
            $this->actingAs($admin, 'web')
                ->get(route('admin.dashboard'))
                ->assertOk()
                ->assertSee('02/01/2027 14:30 WITA');

            $this->actingAs($admin, 'web')
                ->get(route('admin.surat.index'))
                ->assertOk()
                ->assertSee('02/01/2027 14:30 WITA');

            $this->actingAs($admin, 'web')
                ->get(route('admin.surat.show', $surat))
                ->assertOk()
                ->assertSee('02/01/2027 14:30 WITA');
        } finally {
            Carbon::setTestNow();
        }
    }
}
