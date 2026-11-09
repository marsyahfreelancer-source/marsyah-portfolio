<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\SkillCategory;
use App\Models\Certificate;

class PortfolioController extends Controller
{
    public function index()
    {
        return view('portfolio', [
            'categories'   => SkillCategory::with('skills')->orderBy('sort_order')->get(),
            'projects'     => Project::orderBy('sort_order')->get(),
            'certificates' => Certificate::orderBy('sort_order')->get(),
        ]);
    }
}
