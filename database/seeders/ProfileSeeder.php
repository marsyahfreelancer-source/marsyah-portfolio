<?php

namespace Database\Seeders;

use App\Models\Profile;
use Illuminate\Database\Seeder;

class ProfileSeeder extends Seeder
{
    public function run(): void
    {
        Profile::create([
            'name' => 'Marsyah Adelia Putri',
            'roles' => ['Flutter Developer', 'Laravel Developer', 'UI Designer'], // ganti sesuai keinginan
            'description' => "Aku seorang developer yang suka membangun aplikasi mobile dengan Flutter dan website dengan Laravel.\nAku senang mengubah ide jadi tampilan yang rapi, hidup, dan nyaman dipakai.",
            'location' => 'Indonesia',
            'available' => true,
            'cv' => 'files/cv-marsyah.pdf',
            'email' => 'marsyahadeliaputri@gmail.com',
            'avatar' => null,
            'started_year' => 2024, // sesuaikan, dipakai untuk hitung tahun belajar
        ]);
    }
}
