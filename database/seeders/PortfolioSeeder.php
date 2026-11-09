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
            ['Nama Proyek 1', 'Aplikasi restoran dengan fitur kasir dan reservasi.', 'https://contoh-proyek-1.com', 'images/projects/proyek-1.jpg', 'var(--pink)', ['Flutter', 'Supabase']],
            ['Nama Proyek 2', 'Aplikasi tracker harian untuk kebiasaan dan target.', 'https://contoh-proyek-2.com', 'images/projects/proyek-2.jpg', 'var(--matcha)', ['Flutter', 'Riverpod']],
            ['Nama Proyek 3', 'Website dengan animasi interaktif dan tampilan modern.', 'https://contoh-proyek-3.com', 'images/projects/proyek-3.jpg', 'var(--pink)', ['Laravel', 'Tailwind']],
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
            ['Nama Sertifikat 1', 'Penyelenggara', 2025, 'images/certificates/sertifikat-1.jpg', '#ffffff', -8],
            ['Nama Sertifikat 2', 'Penyelenggara', 2025, 'images/certificates/sertifikat-2.jpg', '#ffffff', 4],
            ['Nama Sertifikat 3', 'Penyelenggara', 2026, 'images/certificates/sertifikat-3.jpg', '#ffffff', -3],
            ['Nama Sertifikat 4', 'Penyelenggara', 2026, 'images/certificates/sertifikat-4.jpg', '#ffffff', 7],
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

