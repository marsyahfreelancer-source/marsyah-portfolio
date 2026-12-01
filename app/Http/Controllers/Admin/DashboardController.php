<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Portfolio;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DashboardController extends Controller
{
    public function index()
    {
        $profile = DB::table('profiles')->first();

        $certCats = DB::table('certificate_categories as c')
            ->leftJoin('certificates as x', 'x.certificate_category_id', '=', 'c.id')
            ->groupBy('c.id', 'c.name', 'c.sort_order')
            ->orderBy('c.sort_order')
            ->get(['c.id', 'c.name', DB::raw('count(x.id) as total')]);

        $skillCats = DB::table('skill_categories')->orderBy('sort_order')->get();
        foreach ($skillCats as $c) {
            $c->skills = DB::table('skills')->where('skill_category_id', $c->id)->orderBy('sort_order')->pluck('name');
        }

        return view('admin.dashboard', [
            'first' => Str::before($profile->name ?? 'Admin', ' '),
            'stats' => [
                'projects' => DB::table('projects')->count(),
                'project_cats' => DB::table('project_categories')->count(),
                'skills' => DB::table('skills')->count(),
                'skill_cats' => DB::table('skill_categories')->count(),
                'certs' => DB::table('certificates')->count(),
                'cert_cats' => DB::table('certificate_categories')->count(),
            ],
            'certCats' => $certCats,
            'maxCert' => (int) $certCats->max('total'),
            'skillCats' => $skillCats,
            'projects' => Portfolio::projects(5),
        ]);
    }
}
