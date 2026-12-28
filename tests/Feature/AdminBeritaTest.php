<?php

namespace Tests\Feature;

use App\Models\Berita;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminBeritaTest extends TestCase
{
    use RefreshDatabase;

    private function buatAdmin(): User
    {
        $user = User::factory()->create();
        $user->is_admin = true;
        $user->save();

        return $user;
    }

    public function test_guest_tidak_bisa_akses_admin_berita(): void
    {
        $this->get('/admin/berita')->assertRedirect(route('admin.login'));
        $this->get('/admin/berita/create')->assertRedirect(route('admin.login'));
        $this->post('/admin/berita', [])->assertRedirect(route('admin.login'));
    }

    public function test_admin_bisa_list_create_upload_update_dan_delete_berita(): void
    {
        Storage::fake('public');
        $admin = $this->buatAdmin();

        $this->actingAs($admin)
            ->get('/admin/berita')
            ->assertOk()
            ->assertSee('Kelola Berita & Pengumuman');

        $file = UploadedFile::fake()->image('kegiatan-desa.jpg', 800, 600);

        $this->actingAs($admin)
            ->post('/admin/berita', [
                'judul' => 'Musyawarah Perencanaan Desa',
                'kategori' => 'Pemerintahan',
                'excerpt' => 'Ringkasan musyawarah desa.',
                'konten' => "Paragraf pertama isi berita.\n\nParagraf kedua isi berita.",
                'gambar' => $file,
                'is_published' => '1',
                'is_utama' => '1',
            ])
            ->assertRedirect(route('admin.berita.index'))
            ->assertSessionHas('admin_status', 'Data Berita berhasil ditambahkan.');

        $berita = Berita::where('slug', 'musyawarah-perencanaan-desa')->first();
        $this->assertNotNull($berita);
        $this->assertSame($admin->id, $berita->user_id);
        $this->assertTrue($berita->is_published);
        $this->assertTrue($berita->is_utama);

        $storedPath = $berita->getRawOriginal('gambar');
        $this->assertNotNull($storedPath);
        Storage::disk('public')->assertExists($storedPath);

        // Pastikan tampil di halaman publik
        $this->get('/berita')->assertOk()->assertSee('Musyawarah Perencanaan Desa');
        $this->get('/berita/' . $berita->slug)->assertOk()->assertSee('Paragraf pertama isi berita.');

        // Update judul (slug harus tetap agar URL lama tidak rusak)
        $this->actingAs($admin)
            ->patch('/admin/berita/' . $berita->id, [
                'judul' => 'Musyawarah Perencanaan Desa Diperbarui',
                'kategori' => 'Pemerintahan',
                'excerpt' => 'Ringkasan baru.',
                'konten' => 'Isi berita diperbarui.',
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.berita.index'))
            ->assertSessionHas('admin_status', 'Data Berita berhasil diperbarui.');

        $berita->refresh();
        $this->assertSame('Musyawarah Perencanaan Desa Diperbarui', $berita->judul);
        $this->assertSame('musyawarah-perencanaan-desa', $berita->slug);

        // Delete berita beserta file gambar
        $this->actingAs($admin)
            ->delete('/admin/berita/' . $berita->id)
            ->assertRedirect(route('admin.berita.index'))
            ->assertSessionHas('admin_status', 'Data Berita berhasil dihapus.');

        $this->assertDatabaseMissing('berita', ['id' => $berita->id]);
        Storage::disk('public')->assertMissing($storedPath);
    }

    public function test_slug_unik_otomatis_dan_scope_published(): void
    {
        $admin = $this->buatAdmin();

        $this->actingAs($admin)->post('/admin/berita', [
            'judul' => 'Berita Sama',
            'kategori' => 'Berita',
            'excerpt' => 'Ringkasan berita pertama.',
            'konten' => 'Konten pertama.',
            'is_published' => '1',
        ]);

        $this->actingAs($admin)->post('/admin/berita', [
            'judul' => 'Berita Sama',
            'kategori' => 'Berita',
            'excerpt' => 'Ringkasan draf kedua.',
            'konten' => 'Konten draf kedua.',
            'is_published' => '0',
        ]);

        $pertama = Berita::where('slug', 'berita-sama')->first();
        $kedua = Berita::where('slug', 'berita-sama-2')->first();

        $this->assertNotNull($pertama);
        $this->assertNotNull($kedua);
        $this->assertFalse($kedua->is_published);

        $this->get('/berita')
            ->assertOk()
            ->assertSee('Ringkasan berita pertama.')
            ->assertDontSee('Ringkasan draf kedua.')
            ->assertDontSee('berita-sama-2');

        $this->get('/berita/berita-sama-2')->assertNotFound();
    }

    public function test_pengumuman_dinamis_dari_database(): void
    {
        $admin = $this->buatAdmin();

        $this->actingAs($admin)->post('/admin/berita', [
            'judul' => 'Jadwal Posyandu Bulan Ini',
            'kategori' => 'Pengumuman',
            'excerpt' => 'Pelayanan posyandu dimulai pukul 08.00 WITA.',
            'konten' => 'Detail jadwal posyandu di balai desa.',
            'is_published' => '1',
        ]);

        $this->get('/berita')
            ->assertOk()
            ->assertSee('Jadwal Posyandu Bulan Ini');
    }
}
