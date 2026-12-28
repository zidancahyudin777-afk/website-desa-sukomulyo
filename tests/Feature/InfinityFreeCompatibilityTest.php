<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class InfinityFreeCompatibilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_route_storage_fallback_melayani_file_public_dan_menolak_traversal(): void
    {
        Storage::fake('public');
        $file = UploadedFile::fake()->image('contoh.jpg', 100, 100);
        $path = $file->storeAs('hero', 'contoh.jpg', 'public');

        $this->get('/storage/' . $path)
            ->assertOk()
            ->assertHeader('Cache-Control');

        $this->get('/storage/hero/tidak-ada.jpg')->assertNotFound();
        $this->get('/storage/../.env')->assertNotFound();
    }

    public function test_endpoint_cron_pdp_memerlukan_token_valid(): void
    {
        Config::set('app.cron_token', 'rahasia-cron-123');

        $this->get('/cron/pdp-bersihkan')->assertForbidden();
        $this->get('/cron/pdp-bersihkan?token=salah')->assertForbidden();

        $this->get('/cron/pdp-bersihkan?token=rahasia-cron-123')
            ->assertOk()
            ->assertSee('OK: Pembersihan data retensi PDP selesai.');
    }

    public function test_command_export_mysql_sql_menghasilkan_file_sql(): void
    {
        $tempOutput = storage_path('framework/testing/test-export.sql');
        File::delete($tempOutput);

        $this->artisan('app:export-mysql-sql', ['--output' => $tempOutput])
            ->assertExitCode(0);

        $this->assertFileExists($tempOutput);
        $sql = File::get($tempOutput);

        $this->assertStringContainsString('SET FOREIGN_KEY_CHECKS=0;', $sql);
        $this->assertStringContainsString('CREATE TABLE `users`', $sql);
        $this->assertStringContainsString('CREATE TABLE `hero_slides`', $sql);
        $this->assertStringContainsString('SET FOREIGN_KEY_CHECKS=1;', $sql);

        File::delete($tempOutput);
    }
}
