<?php

namespace Tests\Feature;

use App\Models\Berita;
use App\Models\KaryaWarga;
use App\Models\PermohonanSurat;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BlockerFixesTest extends TestCase
{
    use RefreshDatabase;

    public function test_disk_public_root_mengarah_ke_public_storage(): void
    {
        $this->assertSame(public_path('storage'), config('filesystems.disks.public.root'));
        $this->assertDirectoryExists(public_path('storage'));
        $this->assertFileExists(public_path('storage/.gitkeep'));
    }

    public function test_lacak_status_permohonan_surat_tampil_dan_aman(): void
    {
        $this->get(route('layanan.status-permohonan'))
            ->assertOk()
            ->assertSee('Cek Status Permohonan Surat');

        PermohonanSurat::create([
            'kode_referensi' => 'SRT-20261228-DUMMY001',
            'jenis_surat' => 'domisili',
            'nama_lengkap' => 'Budi Santoso',
            'nik_encrypted' => '6409010101900001',
            'nik_hash' => hash('sha256', '6409010101900001'),
            'no_hp_encrypted' => '081234567890',
            'dusun' => 'Dusun I',
            'alamat' => 'RT 01, Dusun I',
            'keperluan' => 'Administrasi bank',
            'status' => 'diproses',
            'catatan_petugas' => 'Berkas sedang diverifikasi Kasi Pelayanan.',
            'persetujuan_pada' => now(),
        ]);

        $this->get(route('layanan.status-permohonan', ['kode' => 'SRT-20261228-DUMMY001']))
            ->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertSee('<meta name="robots" content="noindex, nofollow">', false)
            ->assertSee('SRT-20261228-DUMMY001')
            ->assertSee('B*** S******')
            ->assertSee('Sedang Diproses')
            ->assertDontSee('Budi Santoso')
            ->assertDontSee('Berkas sedang diverifikasi Kasi Pelayanan.')
            ->assertDontSee('6409010101900001')
            ->assertDontSee('081234567890');

        $this->get(route('layanan.status-permohonan', ['kode' => 'SRT-TIDAK-ADA']))
            ->assertOk()
            ->assertSee('Tidak Terdaftar');
    }

    public function test_konten_terbaru_tampil_paling_atas_dan_pesan_sukses_manusiawi(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['is_admin' => true]);

        $lama = Berita::create([
            'slug' => 'berita-lama',
            'judul' => 'Berita Lama Pertama',
            'kategori' => 'Pemerintahan',
            'konten' => 'Konten lama.',
            'published_at' => now()->subDays(2),
            'is_published' => true,
            'created_at' => now()->subDays(2),
        ]);

        $baru = Berita::create([
            'slug' => 'berita-baru',
            'judul' => 'Berita Baru Teratas',
            'kategori' => 'Pemerintahan',
            'konten' => 'Konten baru.',
            'published_at' => now()->subDay(),
            'is_published' => true,
            'created_at' => now(),
        ]);

        $this->get(route('berita.index'))
            ->assertOk()
            ->assertSeeInOrder([$baru->judul, $lama->judul]);

        $this->actingAs($admin)
            ->get(route('admin.berita.index'))
            ->assertOk()
            ->assertSeeInOrder([$baru->judul, $lama->judul]);

        $this->actingAs($admin)
            ->post(route('admin.karya.store'), [
                'judul' => 'Anyaman Bambu Sukomulyo',
                'kategori' => 'Kriya & Kerajinan',
                'pembuat' => 'Kelompok Kriya',
                'deskripsi' => 'Karya anyaman warga desa.',
                'gambar' => UploadedFile::fake()->image('anyaman.jpg', 800, 600),
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.karya.index'))
            ->assertSessionHas('admin_status', 'Data Karya Warga berhasil ditambahkan.');

        $karya = KaryaWarga::where('judul', 'Anyaman Bambu Sukomulyo')->firstOrFail();

        $this->actingAs($admin)
            ->patch(route('admin.karya.update', $karya), [
                'judul' => 'Anyaman Bambu Sukomulyo Baru',
                'kategori' => 'Kriya & Kerajinan',
                'pembuat' => 'Kelompok Kriya',
                'deskripsi' => 'Karya anyaman diperbarui.',
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.karya.index'))
            ->assertSessionHas('admin_status', 'Data Karya Warga berhasil diperbarui.');

        $this->actingAs($admin)
            ->delete(route('admin.karya.destroy', $karya))
            ->assertRedirect(route('admin.karya.index'))
            ->assertSessionHas('admin_status', 'Data Karya Warga berhasil dihapus.');
    }

    public function test_daftar_berita_publik_urut_terbaru_ke_terlama_meski_created_at_sama(): void
    {
        $sameCreatedAt = now()->subDays(4);

        Berita::create([
            'slug' => 'berita-14-des',
            'judul' => 'Berita Tanggal 14 Desember',
            'kategori' => 'Pengumuman',
            'konten' => 'Konten 14 Des.',
            'published_at' => now()->subDays(14),
            'is_published' => true,
            'created_at' => $sameCreatedAt,
        ]);

        Berita::create([
            'slug' => 'berita-13-des',
            'judul' => 'Berita Tanggal 13 Desember',
            'kategori' => 'Pengumuman',
            'konten' => 'Konten 13 Des.',
            'published_at' => now()->subDays(15),
            'is_published' => true,
            'created_at' => $sameCreatedAt,
        ]);

        Berita::create([
            'slug' => 'berita-12-des',
            'judul' => 'Berita Tanggal 12 Desember',
            'kategori' => 'Pengumuman',
            'konten' => 'Konten 12 Des.',
            'published_at' => now()->subDays(16),
            'is_published' => true,
            'created_at' => $sameCreatedAt,
        ]);

        Berita::create([
            'slug' => 'berita-hari-ini',
            'judul' => 'Berita Paling Baru Hari Ini',
            'kategori' => 'Pemerintahan',
            'konten' => 'Konten terbaru.',
            'published_at' => now(),
            'is_published' => true,
            'created_at' => now(),
        ]);

        $this->get(route('berita.index'))
            ->assertOk()
            ->assertSeeInOrder([
                'Berita Paling Baru Hari Ini',
                'Berita Tanggal 14 Desember',
                'Berita Tanggal 13 Desember',
                'Berita Tanggal 12 Desember',
            ]);
    }
}
