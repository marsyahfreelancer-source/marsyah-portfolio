<?php

namespace Database\Seeders;

use App\Models\CertificateCategory;
use Illuminate\Database\Seeder;

class CertificateSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'Pemrograman & AI' => [
                ['Dasar AI', 'Dicoding', 2026, 'images/certificates/Dasar AI.jpg'],
                ['Machine Learning', 'Dicoding', 2026, 'images/certificates/Machine Learning.jpg'],
                ['Pemrograman Python Dasar', 'Dicoding', 2026, 'images/certificates/Pemrograman Python Dasar.jpg'],
                ['Prompt Engineering untuk Software Developer', 'Dicoding', 2026, 'images/certificates/Promt Enginering untuk Sofware Developer.jpg'],
            ],
            'Kepemimpinan & Diri' => [
                ['Strategi Pengembangan Diri', 'Dicoding', 2026, 'images/certificates/Strategi Pengembangan Diri.jpg'],
                ['Young On Top Leadership Program', 'Yoters', 2025, 'images/certificates/Young On Top Leadership Program.jpg'],
                ['Yot Leader', 'Yoters', 2025, 'images/certificates/Yot Leaders.jpg'],
            ],
            'Lomba & Prestasi' => [
                ['OSN Hari Pahlawan 2023', 'Yapresindo', 2023, 'images/certificates/OSN Hari Pahlawan 2023.jpg'],
            ],
        ];

        $i = 0;
        foreach ($data as $category => $items) {
            $cat = CertificateCategory::create(['name' => $category, 'sort_order' => $i++]);

            foreach ($items as $j => [$title, $issuer, $year, $image]) {
                $cat->certificates()->create([
                    'title' => $title,
                    'issuer' => $issuer,
                    'year' => $year,
                    'image_path' => $image,
                    'credential_url' => null, // isi link kredensial kalau ada
                    'sort_order' => $j,
                ]);
            }
        }
    }
}
