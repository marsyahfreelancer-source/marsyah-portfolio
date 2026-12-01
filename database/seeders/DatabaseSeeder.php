<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin dashboard. Isi ADMIN_EMAIL & ADMIN_PASSWORD di .env
        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'marsyahadeliaputri@gmail.com')],
            [
                'name' => 'Marsyah Adelia Putri',
                'password' => Hash::make(env('ADMIN_PASSWORD', 'ganti-password-ini')),
                'email_verified_at' => now(),
            ]
        );

        $this->call([
            ProfileSeeder::class,
            SocialLinkSeeder::class,
            SkillSeeder::class,        // harus sebelum ProjectSeeder
            ProjectSeeder::class,
            CertificateSeeder::class,
        ]);
    }
}
