<?php

namespace Database\Seeders;

use App\Models\SkillCategory;
use Illuminate\Database\Seeder;

class SkillSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'Mobile' => ['Flutter', 'Riverpod'],
            'Web' => ['Laravel', 'Tailwind CSS'],
            'Desktop & Database' => ['Electron', 'SQLite'],
            'Desain & Tools' => ['Figma', 'Git'],
        ];

        $i = 0;
        foreach ($data as $category => $skills) {
            $cat = SkillCategory::create(['name' => $category, 'sort_order' => $i++]);

            foreach ($skills as $j => $name) {
                $cat->skills()->create(['name' => $name, 'sort_order' => $j]);
            }
        }
    }
}
