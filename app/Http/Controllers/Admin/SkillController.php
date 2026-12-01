<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Portfolio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SkillController extends Controller
{
    public function index()
    {
        $cats = DB::table('skill_categories')->orderBy('sort_order')->get();
        foreach ($cats as $c) {
            $c->skills = DB::table('skills')->where('skill_category_id', $c->id)->orderBy('sort_order')->get();
        }
        return view('admin.skills', compact('cats'));
    }

    public function storeCategory(Request $r)
    {
        $d = $r->validate(['name' => 'required|string|max:255']);
        DB::table('skill_categories')->insert($d + [
            'sort_order' => Portfolio::nextOrder('skill_categories'), 'created_at' => now(), 'updated_at' => now(),
        ]);
        return back()->with('ok', 'Kategori ditambahkan.');
    }

    public function updateCategory(Request $r, $id)
    {
        $d = $r->validate(['name' => 'required|string|max:255']);
        DB::table('skill_categories')->where('id', $id)->update($d + ['updated_at' => now()]);
        return back()->with('ok', 'Kategori diperbarui.');
    }

    public function destroyCategory($id)
    {
        DB::transaction(function () use ($id) {
            $ids = DB::table('skills')->where('skill_category_id', $id)->pluck('id');
            DB::table('project_skill')->whereIn('skill_id', $ids)->delete();
            DB::table('skills')->where('skill_category_id', $id)->delete();
            DB::table('skill_categories')->where('id', $id)->delete();
        });
        return back()->with('ok', 'Kategori dan skill di dalamnya dihapus.');
    }

    public function store(Request $r)
    {
        $d = $r->validate(['name' => 'required|string|max:255', 'skill_category_id' => 'required|exists:skill_categories,id']);
        DB::table('skills')->insert($d + [
            'sort_order' => Portfolio::nextOrder('skills', 'skill_category_id', $d['skill_category_id']),
            'created_at' => now(), 'updated_at' => now(),
        ]);
        return back()->with('ok', 'Skill ditambahkan.');
    }

    public function update(Request $r, $id)
    {
        $d = $r->validate(['name' => 'required|string|max:255']);
        DB::table('skills')->where('id', $id)->update($d + ['updated_at' => now()]);
        return back()->with('ok', 'Skill diperbarui.');
    }

    public function destroy($id)
    {
        DB::transaction(function () use ($id) {
            DB::table('project_skill')->where('skill_id', $id)->delete();
            DB::table('skills')->where('id', $id)->delete();
        });
        return back()->with('ok', 'Skill dihapus.');
    }
}
