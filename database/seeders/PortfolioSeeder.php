<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Project;
use App\Models\SkillCategory;
use App\Models\Skill;
use App\Models\Certificate;
class PortfolioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void {
        // Skill
        $skills = [
            'Mobile'         => [['Flutter', 90], ['Riverpod', 80]],
            'Web'            => [['Laravel', 85], ['Tailwind CSS', 88]],
            'Desain & Tools' => [['Figma', 82], ['Git', 78]],
        ];

        $order = 0;
        foreach ($skills as $categoryName => $items) {
            $category = SkillCategory::create([
                'name' => $categoryName,
                'sort_order' => $order++,
            ]);

            foreach ($items as $i => [$name, $percentage]) {
                $category->skills()->create([
                    'name' => $name,
                    'percentage' => $percentage,
                    'sort_order' => $i,
                ]);
            }
        }
        // Proyek
        $projects = [
            ['Kasir Restoran', 'Aplikasi restoran dengan fitur kasir dan reservasi.', 'https://contoh-proyek-1.com', 'images/Projects/Aplikasi Kasir.png', 'var(--pink)', ['Electron', 'SQLite']],
            ['Tracker Harian', 'Aplikasi tracker harian untuk kebiasaan dan target.', 'https://contoh-proyek-2.com', 'images/Projects/Aplikasi Kasir.png', 'var(--matcha)', ['Flutter', 'Riverpod']],
            ['Website Modern', 'Website dengan animasi interaktif dan tampilan modern.', 'https://contoh-proyek-3.com', 'images/Projects/Redesign Web BPMP NTB.png', 'var(--pink)', ['Laravel', 'Tailwind']],
            ['Kasir Restoran', 'Aplikasi restoran dengan fitur kasir dan reservasi.', 'https://contoh-proyek-1.com', 'images/Projects/Aplikasi Kasir.png', 'var(--pink)', ['Flutter', 'Supabase']],
            ['Tracker Harian', 'Aplikasi tracker harian untuk kebiasaan dan target.', 'https://contoh-proyek-2.com', 'images/Projects/Aplikasi Kasir.png', 'var(--matcha)', ['Flutter', 'Riverpod']],
            ['Website Modern', 'Website dengan animasi interaktif dan tampilan modern.', 'https://contoh-proyek-3.com', 'images/Projects/Redesign Web BPMP NTB.png', 'var(--pink)', ['Figma']],    
        ];

        foreach ($projects as $i => [$title, $desc, $url, $image, $color, $tech]) {
            Project::create([
                'title' => $title,
                'description' => $desc,
                'url' => $url,
                'cover_image' => $image,
                'cover_color' => $color,
                'tech' => $tech,
                'sort_order' => $i,
            ]);
        }

        // Sertifikat
        $certificates = [
            ['Dasar AI', 'Dicoding', 2026, 'images/certificates/Dasar AI.jpg', '#ffffff', -8],
            ['Yot Leader', 'Yoters', 2025, 'images/certificates/Yot Leaders.jpg', '#ffffff', 4],
            ['Young On Top Leadership Program', 'Yoters', 2025, 'images/certificates/Young On Top Leadership Program.jpg', '#ffffff', -3],
            ['OSN Hari Pahlawan 2023', 'Yapresindo', 2023, 'images/certificates/OSN Hari Pahlawan 2023.jpg', '#ffffff', 7],
            ['Machine Learning', 'Dicoding', 2026, 'images/certificates/Machine Learning.jpg', '#ffffff', -8],
            ['Pemrograman Python Dasar', 'Dicoding', 2026, 'images/certificates/Pemrograman Python Dasar.jpg', '#ffffff', 4],
            ['Prompt Engineering untuk Software Developer', 'Dicoding', 2026, 'images/certificates/Promt Enginering untuk Sofware Developer.jpg', '#ffffff', -3],
            ['Strategi Pengembangan Diri', 'Dicoding', 2026, 'images/certificates/Strategi Pengembangan Diri.jpg', '#ffffff', 7],
        ];

        foreach ($certificates as $i => [$title, $issuer, $year, $image, $bg, $rot]) {
            Certificate::create([
                'title' => $title,
                'issuer' => $issuer,
                'year' => $year,
                'image_path' => $image,
                'bg_color' => $bg,
                'rotation' => $rot,
                'sort_order' => $i,
            ]);
        }
    }
}

