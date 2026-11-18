<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminPassword = env('ADMIN_INITIAL_PASSWORD');

        if (!$adminPassword) {
            throw new RuntimeException('ADMIN_INITIAL_PASSWORD wajib diatur di file .env sebelum menjalankan seeder.');
        }

        // Pengajuan dibuat oleh tamu: satu-satunya akun yang perlu disiapkan adalah admin.
        User::firstOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Admin',
                'email' => 'admin@kantor.com',
                'password' => Hash::make($adminPassword),
                'role' => 'admin',
            ]
        );
    }
}
