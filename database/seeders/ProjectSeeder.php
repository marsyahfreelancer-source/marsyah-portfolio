<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\Skill;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        // slug dipakai sebagai data-f di filter
        $cats = [];
        foreach (['mobile' => 'Mobile', 'web' => 'Web', 'desktop' => 'Desktop'] as $slug => $name) {
            $cats[$slug] = ProjectCategory::create([
                'name' => $name,
                'slug' => $slug,
                'sort_order' => count($cats),
            ]);
        }

        $projects = [
            [
                'cat' => 'desktop',
                'title' => 'Kasir Restoran',
                'description' => 'Aplikasi restoran dengan fitur kasir dan reservasi.',
                'github_url' => null,   // isi link repo
                'demo_url' => null,
                'skills' => ['Electron', 'SQLite'],
            ],
            [
                'cat' => 'mobile',
                'title' => 'Tracker Harian',
                'description' => 'Aplikasi tracker harian untuk kebiasaan dan target.',
                'github_url' => null,
                'demo_url' => null,     // belum ada demo -> di Blade tampilkan "Demo segera"
                'skills' => ['Flutter', 'Riverpod'],
            ],
            [
                'cat' => 'web',
                'title' => 'Website Modern',
                'description' => 'Website dengan animasi interaktif dan tampilan modern.',
                'github_url' => null,
                'demo_url' => null,
                'skills' => ['Laravel', 'Tailwind CSS'],
            ],
        ];

        foreach ($projects as $i => $p) {
            $project = Project::create([
                'project_category_id' => $cats[$p['cat']]->id,
                'title' => $p['title'],
                'description' => $p['description'],
                'github_url' => $p['github_url'],
                'demo_url' => $p['demo_url'],
                'sort_order' => $i,
            ]);

            $project->skills()->attach(
                Skill::whereIn('name', $p['skills'])->pluck('id')
            );
        }
    }
}
