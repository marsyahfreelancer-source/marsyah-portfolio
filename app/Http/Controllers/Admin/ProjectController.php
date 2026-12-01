<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Portfolio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProjectController extends Controller
{
    public function index()
    {
        return view('admin.projects.index', [
            'projects' => Portfolio::projects(),
            'categories' => DB::table('project_categories')->orderBy('sort_order')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.projects.form', $this->formData());
    }

    public function edit($id)
    {
        $project = DB::table('projects')->find($id);
        abort_if(! $project, 404);
        return view('admin.projects.form', $this->formData($project));
    }

    public function store(Request $r)
    {
        $this->save($r);
        return redirect()->route('admin.projects')->with('ok', 'Project ditambahkan.');
    }

    public function update(Request $r, $id)
    {
        abort_if(! DB::table('projects')->where('id', $id)->exists(), 404);
        $this->save($r, (int) $id);
        return redirect()->route('admin.projects')->with('ok', 'Project diperbarui.');
    }

    public function destroy($id)
    {
        DB::transaction(function () use ($id) {
            DB::table('project_skill')->where('project_id', $id)->delete();
            DB::table('projects')->where('id', $id)->delete();
        });
        return back()->with('ok', 'Project dihapus.');
    }

    public function storeCategory(Request $r)
    {
        $d = $r->validate(['name' => 'required|string|max:255']);
        DB::table('project_categories')->insert([
            'name' => $d['name'], 'slug' => Portfolio::slugFor('project_categories', $d['name']),
            'sort_order' => Portfolio::nextOrder('project_categories'), 'created_at' => now(), 'updated_at' => now(),
        ]);
        return back()->with('ok', 'Kategori ditambahkan.');
    }

    public function destroyCategory($id)
    {
        DB::transaction(function () use ($id) {
            DB::table('projects')->where('project_category_id', $id)->update(['project_category_id' => null]);
            DB::table('project_categories')->where('id', $id)->delete();
        });
        return back()->with('ok', 'Kategori dihapus.');
    }

    private function formData($project = null): array
    {
        $skillCats = DB::table('skill_categories')->orderBy('sort_order')->get();
        foreach ($skillCats as $c) {
            $c->skills = DB::table('skills')->where('skill_category_id', $c->id)->orderBy('sort_order')->get();
        }
        return [
            'project' => $project,
            'categories' => DB::table('project_categories')->orderBy('sort_order')->get(),
            'skillCats' => $skillCats,
            'selected' => $project ? DB::table('project_skill')->where('project_id', $project->id)->pluck('skill_id')->all() : [],
        ];
    }

    private function save(Request $r, ?int $id = null): void
    {
        $d = $r->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:2000',
            'project_category_id' => 'nullable|exists:project_categories,id',
            'github_url' => 'nullable|url|max:255',
            'demo_url' => 'nullable|url|max:255',
            'skills' => 'nullable|array',
            'skills.*' => 'exists:skills,id',
        ]);
        $row = [
            'title' => $d['title'], 'description' => $d['description'],
            'project_category_id' => $d['project_category_id'] ?? null,
            'github_url' => $d['github_url'] ?? null, 'demo_url' => $d['demo_url'] ?? null,
            'updated_at' => now(),
        ];

        DB::transaction(function () use ($row, $d, &$id) {
            if ($id) {
                DB::table('projects')->where('id', $id)->update($row);
            } else {
                $id = DB::table('projects')->insertGetId($row + [
                    'sort_order' => Portfolio::nextOrder('projects'), 'created_at' => now(),
                ]);
            }
            DB::table('project_skill')->where('project_id', $id)->delete();
            foreach (array_unique($d['skills'] ?? []) as $sid) {
                DB::table('project_skill')->insert(['project_id' => $id, 'skill_id' => $sid]);
            }
        });
    }
}
