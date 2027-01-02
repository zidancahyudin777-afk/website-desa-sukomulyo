<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LayananPotensiTest extends TestCase
{
    use RefreshDatabase;
    public function test_semua_halaman_layanan_dan_potensi_ok(): void
    {
        $this->get('/layanan/e-surat')->assertOk()->assertSee('E-Surat');
        $this->get('/layanan/e-lapor')->assertOk()->assertSee('E-Lapor');
        $this->get('/layanan/e-lapor/lacak')->assertOk()->assertSee('Lacak Status Tiket');
        $this->get('/potensi/wisata')->assertOk()->assertSee('Destinasi Wisata');
        $this->get('/potensi/umkm')->assertOk()->assertSee('Katalog UMKM');
        $this->get('/potensi/karya-warga')->assertOk()->assertSee('Karya');
    }

    public function test_validasi_dan_pengajuan_esurat(): void
    {
        Storage::fake('private');

        $this->post('/layanan/e-surat', [
            'jenis_surat' => 'sku',
            'nama_lengkap' => 'Budi Santoso',
            'nik' => '123', // Tidak 16 digit
        ])->assertSessionHasErrors(['nik', 'no_hp', 'dusun', 'alamat', 'keperluan', 'ktp', 'kk']);

        $response = $this->post('/layanan/e-surat', [
            'jenis_surat' => 'domisili',
            'nama_lengkap' => 'Budi Santoso',
            'nik' => '6409040101900001',
            'no_hp' => '081234567890',
            'dusun' => 'Dusun I',
            'alamat' => 'RT 01, Dusun I, Desa Suko Mulyo',
            'keperluan' => 'Pengurusan administrasi kependudukan warga.',
            'data_tambahan' => [
                'status_tinggal' => 'Penduduk Tetap',
                'lama_tinggal' => '4 tahun',
            ],
            'ktp' => UploadedFile::fake()->image('ktp-budi.jpg', 600, 400),
            'kk' => UploadedFile::fake()->create('kk-budi.pdf', 120, 'application/pdf'),
            'persetujuan' => '1',
        ]);

        $response->assertRedirect(route('esurat.index'))
            ->assertSessionHas('esurat_success');
    }

    public function test_pengajuan_elapor_dan_lacak_tiket(): void
    {
        $response = $this->post('/layanan/e-lapor', [
            'kategori_laporan' => 'infrastruktur',
            'lokasi' => 'RT 02, Dusun II',
            'judul_laporan' => 'Lampu jalan padam di simpang dusun',
            'isi_laporan' => 'Mohon pengecekan lampu penerangan jalan di area simpang dua.',
            'nama_pelapor' => 'Warga Suko Mulyo',
            'kontak_pelapor' => '081234567890',
            'persetujuan' => '1',
        ]);

        $response->assertRedirect(route('elapor.index'))
            ->assertSessionHas('elapor_success');

        $tiket = session('elapor_success')['tiket'];

        $this->get('/layanan/e-lapor/lacak?tiket=' . $tiket)
            ->assertOk()
            ->assertSee($tiket)
            ->assertSee('Infrastruktur &amp; Jalan Lingkungan', false)
            ->assertSee('W**** S*** M****')
            ->assertDontSee('Lampu jalan padam di simpang dusun')
            ->assertDontSee('081234567890');

        $this->get('/layanan/e-lapor/lacak?tiket=DEMO-LPR-001')
            ->assertOk()
            ->assertSee('Tidak Terdaftar');
    }

    public function test_beranda_memuat_semua_tautan_aktif(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee(route('profil.index'), false)
            ->assertSee(route('berita.index'), false)
            ->assertSee(route('galeri.index'), false)
            ->assertSee(route('esurat.index'), false)
            ->assertSee(route('elapor.index'), false)
            ->assertSee(route('elapor.tracking'), false)
            ->assertSee(route('wisata.index'), false)
            ->assertSee(route('umkm.index'), false)
            ->assertSee(route('karya.index'), false);
    }
}
