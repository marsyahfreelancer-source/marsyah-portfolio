<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class Portfolio
{
    /** Project + nama kategori + daftar nama skill. */
    public static function projects(?int $limit = null)
    {
        $q = DB::table('projects as p')
            ->leftJoin('project_categories as c', 'c.id', '=', 'p.project_category_id')
            ->select('p.*', 'c.name as category')
            ->orderBy('p.sort_order')->orderBy('p.id');
        if ($limit) {
            $q->limit($limit);
        }
        $rows = $q->get();

        $skills = DB::table('project_skill as ps')
            ->join('skills as s', 's.id', '=', 'ps.skill_id')
            ->whereIn('ps.project_id', $rows->pluck('id'))
            ->orderBy('s.sort_order')
            ->get(['ps.project_id', 's.name'])
            ->groupBy('project_id');

        foreach ($rows as $r) {
            $r->skills = $skills->get($r->id, collect())->pluck('name');
        }
        return $rows;
    }

    public static function nextOrder(string $table, ?string $col = null, $val = null): int
    {
        $max = DB::table($table)->when($col, fn ($q) => $q->where($col, $val))->max('sort_order');
        return $max === null ? 0 : $max + 1;
    }

    public static function slugFor(string $table, string $name): string
    {
        $base = Str::slug($name) ?: 'kategori';
        $slug = $base;
        for ($i = 2; DB::table($table)->where('slug', $slug)->exists(); $i++) {
            $slug = $base . '-' . $i;
        }
        return $slug;
    }

    /** Simpan upload ke public/<dir> dan kembalikan path relatif (sama seperti data lama). */
    public static function upload($file, string $dir): string
{
    $name = Str::random(40) . '.' . $file->extension();

    Storage::disk('public')->putFileAs($dir, $file, $name);

    return 'storage/' . $dir . '/' . $name;
}
}
