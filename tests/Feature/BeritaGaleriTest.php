<?php

namespace Tests\Feature;

use App\Support\KontenPublik;
use Database\Seeders\BeritaSeeder;
use Database\Seeders\GaleriSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BeritaGaleriTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([BeritaSeeder::class, GaleriSeeder::class]);
    }
    public function test_halaman_berita_dan_galeri_ok(): void
    {
        $this->get('/berita')->assertOk()->assertSee('Berita');
        $this->get('/galeri')->assertOk()->assertSee('Galeri Kegiatan');
    }

    public function test_detail_berita_valid_ok(): void
    {
        foreach (KontenPublik::berita() as $b) {
            $this->get('/berita/' . $b['slug'])->assertOk()->assertSee($b['judul']);
        }
    }

    public function test_slug_tidak_ditemukan_atau_tidak_valid_404(): void
    {
        $this->get('/berita/tidak-ada-artikel-ini')->assertNotFound();
        $this->get('/berita/Slug_Tidak..Valid')->assertNotFound();
    }

    public function test_filter_kategori_whitelist_dan_pagination(): void
    {
        $this->get('/berita?kategori=pembangunan')->assertOk()->assertSee('Pembangunan');
        $this->get('/berita?kategori=<script>')->assertOk()->assertDontSee('<script>', false);
        $this->get('/berita?page=99')->assertOk();
    }

    public function test_navigasi_galeri_ada_di_navbar_dan_footer(): void
    {
        $this->get('/')->assertOk()->assertSee(route('galeri.index'), false);
    }
}
