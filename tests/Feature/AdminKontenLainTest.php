<?php

namespace Tests\Feature;

use App\Models\Galeri;
use App\Models\KaryaWarga;
use App\Models\Umkm;
use App\Models\User;
use App\Models\Wisata;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminKontenLainTest extends TestCase
{
    use RefreshDatabase;

    private function buatAdmin(): User
    {
        $user = User::factory()->create();
        $user->is_admin = true;
        $user->save();

        return $user;
    }

    public function test_guest_tidak_bisa_akses_admin_galeri_wisata_umkm_karya(): void
    {
        $this->get('/admin/galeri')->assertRedirect(route('admin.login'));
        $this->get('/admin/wisata')->assertRedirect(route('admin.login'));
        $this->get('/admin/umkm')->assertRedirect(route('admin.login'));
        $this->get('/admin/karya-warga')->assertRedirect(route('admin.login'));
    }

    public function test_admin_crud_galeri_dan_scope_published(): void
    {
        Storage::fake('public');
        $admin = $this->buatAdmin();

        $this->actingAs($admin)->get('/admin/galeri')->assertOk()->assertSee('Kelola Galeri Kegiatan');

        $file = UploadedFile::fake()->image('rapat.jpg', 800, 600);
        $this->actingAs($admin)->post('/admin/galeri', [
            'judul' => 'Rapat Koordinasi Desa',
            'kategori' => 'Pemerintahan Desa',
            'deskripsi' => 'Rapat perangkat desa bulanan.',
            'urutan' => 1,
            'gambar' => $file,
            'is_published' => '1',
        ])->assertRedirect(route('admin.galeri.index'));

        $galeri = Galeri::where('judul', 'Rapat Koordinasi Desa')->firstOrFail();
        $path = $galeri->getRawOriginal('gambar');
        Storage::disk('public')->assertExists($path);

        $this->get('/galeri')->assertOk()->assertSee('Rapat Koordinasi Desa');

        // Update ke draf dan hapus file fisik lebih dulu untuk memastikan tidak error
        Storage::disk('public')->delete($path);
        $this->actingAs($admin)->patch('/admin/galeri/' . $galeri->id, [
            'judul' => 'Rapat Koordinasi Draf',
            'kategori' => 'Pemerintahan Desa',
            'urutan' => 2,
            'is_published' => '0',
        ])->assertRedirect(route('admin.galeri.index'));

        $this->get('/galeri')->assertOk()->assertDontSee('Rapat Koordinasi Draf');

        $this->actingAs($admin)->delete('/admin/galeri/' . $galeri->id)
            ->assertRedirect(route('admin.galeri.index'));
        $this->assertDatabaseMissing('galeri', ['id' => $galeri->id]);
    }

    public function test_admin_crud_wisata_dan_scope_published(): void
    {
        Storage::fake('public');
        $admin = $this->buatAdmin();

        $this->actingAs($admin)->get('/admin/wisata')->assertOk()->assertSee('Kelola Destinasi Wisata');

        $this->actingAs($admin)->post('/admin/wisata', [
            'nama' => 'Taman Embung Suko Mulyo',
            'kategori' => 'Wisata Alam',
            'alamat' => 'Dusun I',
            'deskripsi' => 'Area rekreasi keluarga.',
            'gambar' => UploadedFile::fake()->image('embung.jpg'),
            'is_published' => '1',
        ])->assertRedirect(route('admin.wisata.index'));

        $wisata = Wisata::where('nama', 'Taman Embung Suko Mulyo')->firstOrFail();
        $path = $wisata->getRawOriginal('gambar');
        Storage::disk('public')->assertExists($path);

        $this->get('/potensi/wisata')->assertOk()->assertSee('Taman Embung Suko Mulyo');

        $this->actingAs($admin)->patch('/admin/wisata/' . $wisata->id, [
            'nama' => 'Taman Embung Baru',
            'kategori' => 'Wisata Alam',
            'deskripsi' => 'Deskripsi diperbarui.',
            'is_published' => '0',
        ])->assertRedirect(route('admin.wisata.index'));

        $this->get('/potensi/wisata')->assertOk()->assertDontSee('Taman Embung Baru');

        $this->actingAs($admin)->delete('/admin/wisata/' . $wisata->id)
            ->assertRedirect(route('admin.wisata.index'));
        $this->assertDatabaseMissing('wisata', ['id' => $wisata->id]);
        Storage::disk('public')->assertMissing($path);
    }

    public function test_admin_crud_umkm_dan_scope_published(): void
    {
        Storage::fake('public');
        $admin = $this->buatAdmin();

        $this->actingAs($admin)->get('/admin/umkm')->assertOk()->assertSee('Kelola Katalog UMKM');

        $this->actingAs($admin)->post('/admin/umkm', [
            'nama_usaha' => 'Keripik Pisang Mulyo',
            'pemilik' => 'Ibu Sari',
            'kategori' => 'Kuliner & Olahan Pangan',
            'deskripsi' => 'Olahan pisang lokal renyah.',
            'gambar' => UploadedFile::fake()->image('keripik.png'),
            'is_published' => '1',
        ])->assertRedirect(route('admin.umkm.index'));

        $umkm = Umkm::where('nama_usaha', 'Keripik Pisang Mulyo')->firstOrFail();
        $path = $umkm->getRawOriginal('gambar');
        Storage::disk('public')->assertExists($path);

        $this->get('/potensi/umkm')->assertOk()->assertSee('Keripik Pisang Mulyo');

        $this->actingAs($admin)->patch('/admin/umkm/' . $umkm->id, [
            'nama_usaha' => 'Keripik Pisang Draf',
            'kategori' => 'Kuliner & Olahan Pangan',
            'deskripsi' => 'Deskripsi diperbarui.',
            'is_published' => '0',
        ])->assertRedirect(route('admin.umkm.index'));

        $this->get('/potensi/umkm')->assertOk()->assertDontSee('Keripik Pisang Draf');

        $this->actingAs($admin)->delete('/admin/umkm/' . $umkm->id)
            ->assertRedirect(route('admin.umkm.index'));
        $this->assertDatabaseMissing('umkm', ['id' => $umkm->id]);
        Storage::disk('public')->assertMissing($path);
    }

    public function test_admin_crud_karya_warga_dan_scope_published(): void
    {
        Storage::fake('public');
        $admin = $this->buatAdmin();

        $this->actingAs($admin)->get('/admin/karya-warga')->assertOk()->assertSee('Kelola Karya &amp; Inovasi Warga', false);

        $this->actingAs($admin)->post('/admin/karya-warga', [
            'judul' => 'Alat Kompos Organik',
            'pembuat' => 'Karang Taruna',
            'kategori' => 'Inovasi & Teknologi Tepat Guna',
            'deskripsi' => 'Inovasi pengolahan sampah organik rumah tangga.',
            'tahun' => '2026',
            'gambar' => UploadedFile::fake()->image('kompos.webp'),
            'is_published' => '1',
        ])->assertRedirect(route('admin.karya.index'));

        $karya = KaryaWarga::where('judul', 'Alat Kompos Organik')->firstOrFail();
        $path = $karya->getRawOriginal('gambar');
        Storage::disk('public')->assertExists($path);

        $this->get('/potensi/karya-warga')->assertOk()->assertSee('Alat Kompos Organik');

        $this->actingAs($admin)->patch('/admin/karya-warga/' . $karya->id, [
            'judul' => 'Alat Kompos Draf',
            'kategori' => 'Inovasi & Teknologi Tepat Guna',
            'deskripsi' => 'Deskripsi diperbarui.',
            'is_published' => '0',
        ])->assertRedirect(route('admin.karya.index'));

        $this->get('/potensi/karya-warga')->assertOk()->assertDontSee('Alat Kompos Draf');

        $this->actingAs($admin)->delete('/admin/karya-warga/' . $karya->id)
            ->assertRedirect(route('admin.karya.index'));
        $this->assertDatabaseMissing('karya_warga', ['id' => $karya->id]);
        Storage::disk('public')->assertMissing($path);
    }
}
