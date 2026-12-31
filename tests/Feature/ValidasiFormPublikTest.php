<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ValidasiFormPublikTest extends TestCase
{
    use RefreshDatabase;

    public function test_submit_elapor_kosong_menampilkan_pesan_indonesia_bukan_validation_required(): void
    {
        $response = $this->from(route('elapor.index'))
            ->post(route('elapor.store'), []);

        $response->assertRedirect(route('elapor.index'))
            ->assertSessionHasErrors([
                'kategori_laporan',
                'judul_laporan',
                'lokasi',
                'isi_laporan',
                'kontak_pelapor',
                'persetujuan',
            ]);

        $errors = session('errors')->all();
        $this->assertNotEmpty($errors);
        foreach ($errors as $pesan) {
            $this->assertStringNotContainsString('validation.', $pesan);
        }

        $page = $this->followingRedirects()
            ->from(route('elapor.index'))
            ->post(route('elapor.store'), []);

        $page->assertOk()
            ->assertSee('Kategori laporan wajib dipilih.')
            ->assertSee('Judul laporan wajib diisi.')
            ->assertSee('Lokasi kejadian wajib diisi.')
            ->assertSee('Uraian laporan wajib diisi.')
            ->assertSee('Nomor HP atau email kontak wajib diisi.')
            ->assertSee('Anda harus menyetujui Kebijakan Privasi sebelum mengirim laporan.')
            ->assertDontSee('validation.required')
            ->assertDontSee('validation.accepted');
    }

    public function test_submit_elapor_format_dan_berkas_tidak_valid_berbahasa_indonesia(): void
    {
        Storage::fake('private');

        $response = $this->post(route('elapor.store'), [
            'kategori_laporan' => 'kategori_tidak_valid',
            'judul_laporan' => 'Abc',
            'lokasi' => 'RT',
            'isi_laporan' => 'Pendek',
            'kontak_pelapor' => '1234',
            'lampiran' => UploadedFile::fake()->create('berbahaya.exe', 3000, 'application/octet-stream'),
            'persetujuan' => '1',
        ]);

        $response->assertSessionHasErrors([
            'kategori_laporan',
            'judul_laporan',
            'lokasi',
            'isi_laporan',
            'kontak_pelapor',
            'lampiran',
        ]);

        foreach (session('errors')->all() as $pesan) {
            $this->assertStringNotContainsString('validation.', $pesan);
        }
    }

    public function test_submit_form_publik_warga_kosong_tidak_menampilkan_validation_mentah(): void
    {
        $reg = $this->post(route('warga.register.store'), []);
        $reg->assertSessionHasErrors(['name', 'email', 'password']);
        foreach (session('errors')->all() as $pesan) {
            $this->assertStringNotContainsString('validation.', $pesan);
        }

        $login = $this->post(route('warga.login.attempt'), []);
        $login->assertSessionHasErrors(['email', 'password']);
        foreach (session('errors')->all() as $pesan) {
            $this->assertStringNotContainsString('validation.', $pesan);
        }
    }
}
