<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;

class PortfolioController extends Controller
{
    public function __invoke(): View
    {
        $projects = Project::query()
            ->where('published', true)
            ->orderBy('sort_order')
            ->get();

        $experiences = Experience::query()
            ->where('public_disclosure_approved', true)
            ->orderBy('sort_order')
            ->orderByDesc('start_date')
            ->get();

        $skills = Skill::query()
            ->orderBy('sort_order')
            ->get();

        $cvPath = config('portfolio.cv_path');
        $cvAvailable = is_string($cvPath) && $cvPath !== '' && Storage::disk('public')->exists($cvPath);

        return view('welcome', [
            'projects' => $projects,
            'experiences' => $experiences,
            'skillGroups' => $skills->groupBy('category')->map(fn ($items, $category): array => [
                'category' => $category,
                'items' => $items->values()->all(),
            ])->values()->all(),
            'profile' => [
                'name' => config('portfolio.name'),
                'title' => config('portfolio.title'),
                'headline' => config('portfolio.headline'),
                'summary' => config('portfolio.summary'),
                'location' => config('portfolio.location'),
                'availability' => config('portfolio.availability'),
                'remoteNote' => config('portfolio.remote_note'),
                'publicEmail' => config('portfolio.public_email') ?: null,
                'linkedinUrl' => config('portfolio.linkedin_url') ?: null,
                'githubUrl' => config('portfolio.github_url') ?: null,
                'cvAvailable' => $cvAvailable,
                'cvUpdatedAt' => config('portfolio.cv_updated_at') ?: null,
            ],
        ]);
    }
}
