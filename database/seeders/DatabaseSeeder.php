<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (! User::where('email', 'test@example.com')->exists()) {
            User::create([
                'name' => 'Test User',
                'email' => 'test@example.com',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]);
        }

        // Password default hanya untuk dev. Ganti via /admin/password sebelum produksi.
        if (! User::where('email', 'admin@desa.test')->exists()) {
            $admin = new User([
                'name' => 'Admin Desa',
                'email' => 'admin@desa.test',
                'password' => Hash::make((string) env('ADMIN_SEED_PASSWORD', 'password')),
            ]);
            $admin->email_verified_at = now();
            $admin->is_admin = true;
            $admin->save();
        }

        $this->call([
            BeritaSeeder::class,
            GaleriSeeder::class,
            WisataSeeder::class,
            UmkmSeeder::class,
            KaryaWargaSeeder::class,
        ]);
    }
}
