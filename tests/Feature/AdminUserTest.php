<?php

namespace Tests\Feature;

use App\Models\Berita;
use App\Models\Galeri;
use App\Models\KaryaWarga;
use App\Models\Umkm;
use App\Models\User;
use App\Models\Wisata;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminUserTest extends TestCase
{
    use RefreshDatabase;

    private function buatAdmin(string $email = 'admin1@desa.test', string $name = 'Admin Satu'): User
    {
        $user = new User([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make('password123'),
        ]);
        $user->email_verified_at = now();
        $user->is_admin = true;
        $user->save();

        return $user;
    }

    public function test_guest_tidak_bisa_akses_manajemen_admin(): void
    {
        $this->get('/admin/admins')->assertRedirect(route('admin.login'));
        $this->get('/admin/admins/create')->assertRedirect(route('admin.login'));
        $this->post('/admin/admins', [])->assertRedirect(route('admin.login'));
    }

    public function test_admin_bisa_list_tambah_edit_dan_reset_password_admin_lain(): void
    {
        $admin = $this->buatAdmin();

        $this->actingAs($admin)->get('/admin/admins')
            ->assertOk()
            ->assertSee('Manajemen Administrator')
            ->assertSee($admin->email);

        // Tambah admin baru
        $this->actingAs($admin)->post('/admin/admins', [
            'name' => 'Sekdes',
            'email' => 'sekdes@desa.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('admin.admins.index'))
            ->assertSessionHas('admin_status', 'Administrator baru berhasil ditambahkan.');

        $sekdes = User::where('email', 'sekdes@desa.test')->firstOrFail();
        $this->assertTrue($sekdes->is_admin);
        $this->assertTrue(Hash::check('password123', $sekdes->password));

        // Email unik ditolak
        $this->actingAs($admin)->post('/admin/admins', [
            'name' => 'Duplikat',
            'email' => 'sekdes@desa.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertSessionHasErrors(['email']);

        // Edit nama & email
        $this->actingAs($admin)->patch('/admin/admins/' . $sekdes->id, [
            'name' => 'Sekretaris Desa',
            'email' => 'sekdes.baru@desa.test',
        ])->assertRedirect(route('admin.admins.index'));

        $sekdes->refresh();
        $this->assertSame('Sekretaris Desa', $sekdes->name);
        $this->assertSame('sekdes.baru@desa.test', $sekdes->email);

        // Reset password admin lain
        $this->actingAs($admin)->patch('/admin/admins/' . $sekdes->id . '/reset-password', [
            'password' => 'rahasia999',
            'password_confirmation' => 'rahasia999',
        ])->assertRedirect(route('admin.admins.index'))
            ->assertSessionHas('admin_status', 'Password admin berhasil di-reset.');

        $sekdes->refresh();
        $this->assertTrue(Hash::check('rahasia999', $sekdes->password));
    }

    public function test_admin_tidak_bisa_hapus_diri_sendiri_atau_admin_terakhir(): void
    {
        $admin = $this->buatAdmin();

        $this->actingAs($admin)->delete('/admin/admins/' . $admin->id)
            ->assertRedirect(route('admin.admins.index'))
            ->assertSessionHas('admin_error');

        $this->assertDatabaseHas('users', ['id' => $admin->id]);

        // Tambah admin kedua, lalu hapus admin kedua harus berhasil
        $kedua = $this->buatAdmin('admin2@desa.test', 'Admin Dua');

        $this->actingAs($admin)->delete('/admin/admins/' . $kedua->id)
            ->assertRedirect(route('admin.admins.index'))
            ->assertSessionHas('admin_status', 'Admin berhasil dihapus.');

        $this->assertDatabaseMissing('users', ['id' => $kedua->id]);
    }

    public function test_seeder_tidak_menimpa_password_admin_existing_dan_cleanup_is_demo(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', 'admin@desa.test')->firstOrFail();
        $admin->password = Hash::make('password-kuat-custom');
        $admin->save();

        // Jalankan ulang seeder
        $this->seed(DatabaseSeeder::class);

        $admin->refresh();
        $this->assertTrue(Hash::check('password-kuat-custom', $admin->password));

        $this->assertSame(0, Berita::where('is_demo', true)->count());
        $this->assertSame(0, Galeri::where('is_demo', true)->count());
        $this->assertSame(0, Wisata::where('is_demo', true)->count());
        $this->assertSame(0, Umkm::where('is_demo', true)->count());
        $this->assertSame(0, KaryaWarga::where('is_demo', true)->count());
    }
}
