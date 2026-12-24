<?php

namespace Tests\Feature;

use App\Models\HeroSlide;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminHeroTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_tidak_bisa_mengakses_admin_hero(): void
    {
        $this->get('/admin/hero')->assertRedirect('/admin/login');
        $this->get('/admin/hero/create')->assertRedirect('/admin/login');
    }

    public function test_admin_bisa_crud_hero_slide(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->get('/admin/hero')
            ->assertOk()
            ->assertSee('Kelola Hero Beranda');

        $file = UploadedFile::fake()->image('balai-desa.jpg', 1600, 900);

        $this->actingAs($admin)
            ->post('/admin/hero', [
                'judul' => 'Selamat Datang di Sukomulyo',
                'subjudul' => 'Melayani warga secara terbuka dan profesional',
                'teks_alt' => 'Pemandangan Balai Desa Sukomulyo',
                'urutan' => 1,
                'is_published' => '1',
                'gambar' => $file,
            ])
            ->assertRedirect('/admin/hero');

        $slide = HeroSlide::first();
        $this->assertNotNull($slide);
        $this->assertSame('Selamat Datang di Sukomulyo', $slide->judul);
        $this->assertTrue($slide->is_published);

        $rawPath = $slide->getRawOriginal('gambar');
        Storage::disk('public')->assertExists($rawPath);

        $newFile = UploadedFile::fake()->image('kegiatan-warga.png', 1600, 900);

        $this->actingAs($admin)
            ->patch('/admin/hero/' . $slide->id, [
                'judul' => 'Judul Hero Diperbarui',
                'subjudul' => 'Subjudul baru',
                'teks_alt' => 'Kegiatan warga desa',
                'urutan' => 2,
                'is_published' => '1',
                'gambar' => $newFile,
            ])
            ->assertRedirect('/admin/hero');

        $slide->refresh();
        $this->assertSame('Judul Hero Diperbarui', $slide->judul);
        $this->assertSame(2, $slide->urutan);
        Storage::disk('public')->assertMissing($rawPath);
        Storage::disk('public')->assertExists($slide->getRawOriginal('gambar'));

        $updatedPath = $slide->getRawOriginal('gambar');

        $this->actingAs($admin)
            ->delete('/admin/hero/' . $slide->id)
            ->assertRedirect('/admin/hero');

        $this->assertDatabaseMissing('hero_slides', ['id' => $slide->id]);
        Storage::disk('public')->assertMissing($updatedPath);
    }

    public function test_beranda_menampilkan_slide_published_dan_menyembunyikan_nonaktif(): void
    {
        HeroSlide::create([
            'judul' => 'Slide Aktif Desa',
            'subjudul' => 'Informasi resmi warga',
            'gambar' => 'hero/slide-aktif.jpg',
            'teks_alt' => 'Foto udara desa aktif',
            'urutan' => 1,
            'is_published' => true,
        ]);

        HeroSlide::create([
            'judul' => 'Slide Nonaktif Desa',
            'subjudul' => 'Tidak boleh tampil',
            'gambar' => 'hero/slide-nonaktif.jpg',
            'teks_alt' => 'Foto tersembunyi',
            'urutan' => 2,
            'is_published' => false,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('storage/hero/slide-aktif.jpg')
            ->assertSee('Foto udara desa aktif')
            ->assertSee('Slide Aktif Desa')
            ->assertDontSee('storage/hero/slide-nonaktif.jpg')
            ->assertDontSee('Slide Nonaktif Desa');
    }

    public function test_beranda_tetap_normal_saat_tabel_hero_slides_kosong(): void
    {
        $this->assertSame(0, HeroSlide::count());

        $this->get('/')
            ->assertOk()
            ->assertSee('Portal Resmi Desa Sukomulyo')
            ->assertSee('home-hero-portal-pattern');
    }
}
