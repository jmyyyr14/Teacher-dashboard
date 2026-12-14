<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $name = env('ADMIN_NAME', 'Administrator');
        $email = env('ADMIN_EMAIL', 'admin@example.com');
        $password = env('ADMIN_PASSWORD');

        if (blank($password)) {
            if (app()->environment(['local', 'testing'])) {
                $password = 'password';
                $this->command?->warn(
                    'ADMIN_PASSWORD belum diisi di .env. Menggunakan password default lokal ("password"). Segera ubah untuk keamanan.'
                );
            } else {
                throw new \RuntimeException(
                    'ADMIN_PASSWORD wajib diisi di .env sebelum menjalankan seeder.'
                );
            }
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make($password),
                'email_verified_at' => now(),
            ]
        );
    }
}
