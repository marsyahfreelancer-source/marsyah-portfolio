<?php

namespace App\Http\Controllers;

use App\Models\CertificateCategory;
use App\Models\Profile;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\SocialLink;

class PortfolioController extends Controller
{
    public function __invoke()
    {
        $profile = Profile::firstOrFail();

        $projectCategories = ProjectCategory::withCount('projects')
            ->orderBy('sort_order')->get();

        $projects = Project::with(['category', 'skills'])
            ->orderBy('sort_order')->get();

        // certificates = experiences, dikelompokkan per kategori
        $certGroups = CertificateCategory::with('certificates')
            ->orderBy('sort_order')->get()
            ->filter(fn ($c) => $c->certificates->isNotEmpty())
            ->values()
            ->map(function ($c) {
                $items = $c->certificates;
                $min = $items->min('year');
                $max = $items->max('year');

                return [
                    'cat'   => $c->name,
                    'title' => $c->name,
                    'meta'  => $items->pluck('issuer')->unique()->implode(' · ')
                               . ' · ' . ($min == $max ? $min : $min . '–' . $max),
                    'items' => $items->map(fn ($i) => [
                        $i->title, (string) $i->year, $i->link,
                    ])->values(),
                ];
            });

        $socialLinks = SocialLink::orderBy('sort_order')->get();

        return view('portfolio', compact(
            'profile', 'projectCategories', 'projects', 'certGroups', 'socialLinks'
        ));
    }
}