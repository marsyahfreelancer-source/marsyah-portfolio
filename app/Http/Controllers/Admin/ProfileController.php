<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Portfolio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    public function edit()
    {
        $profile = DB::table('profiles')->first();
        $roles = json_decode($profile->roles ?? '[]', true);
        if (is_string($roles)) {
            $roles = json_decode($roles, true);
        }

        return view('admin.profile', [
            'profile' => $profile,
            'roles' => is_array($roles) ? $roles : [],
            'links' => DB::table('social_links')->orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $r)
    {
        $d = $r->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'location' => 'nullable|string|max:255',
            'started_year' => 'nullable|integer|between:1990,2100',
            'description' => 'nullable|string|max:2000',
            'roles' => 'nullable|array',
            'roles.*' => 'nullable|string|max:60',
            'avatar' => 'nullable|image|max:2048',
            'cv' => 'nullable|file|mimes:pdf|max:5120',
            'links' => 'nullable|array',
            'links.*.name' => 'nullable|string|max:60',
            'links.*.url' => 'nullable|string|max:255',
        ]);

        $profile = DB::table('profiles')->first();
        $row = [
            'name' => $d['name'],
            'email' => $d['email'] ?? null,
            'location' => $d['location'] ?? null,
            'started_year' => $d['started_year'] ?? null,
            'description' => $d['description'] ?? null,
            'roles' => json_encode(array_values(array_filter($d['roles'] ?? [])), JSON_UNESCAPED_UNICODE),
            'available' => $r->boolean('available'),
            'updated_at' => now(),
        ];
        if ($r->hasFile('avatar')) {
            $row['avatar'] = Portfolio::upload($r->file('avatar'), 'images/profile');
        }
        if ($r->hasFile('cv')) {
            $row['cv'] = Portfolio::upload($r->file('cv'), 'files');
        }

        DB::transaction(function () use ($profile, $row, $d) {
            DB::table('profiles')->where('id', $profile->id)->update($row);

            DB::table('social_links')->delete();
            $i = 0;
            foreach ($d['links'] ?? [] as $l) {
                if (empty($l['name']) || empty($l['url'])) {
                    continue;
                }
                DB::table('social_links')->insert([
                    'name' => $l['name'], 'url' => $l['url'], 'icon' => Str::slug($l['name']),
                    'sort_order' => $i++, 'created_at' => now(), 'updated_at' => now(),
                ]);
            }
        });

        return back()->with('ok', 'Profil tersimpan.');
    }
}
