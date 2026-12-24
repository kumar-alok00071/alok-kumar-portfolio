<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ResumeController extends Controller
{
    public function show(): View
    {
        $cvPath = config('portfolio.cv_path');
        $cvAvailable = is_string($cvPath) && $cvPath !== '' && Storage::disk('public')->exists($cvPath);

        return view('resume', [
            'experiences' => Experience::query()
                ->where('public_disclosure_approved', true)
                ->orderBy('sort_order')
                ->orderByDesc('start_date')
                ->get(),
            'skillsByCategory' => Skill::query()
                ->orderBy('sort_order')
                ->get()
                ->groupBy('category'),
            'projects' => Project::query()
                ->where('published', true)
                ->orderBy('sort_order')
                ->get(),
            'cvAvailable' => $cvAvailable,
        ]);
    }

    public function download(): StreamedResponse
    {
        $cvPath = config('portfolio.cv_path');

        abort_unless(
            is_string($cvPath) && $cvPath !== '' && Storage::disk('public')->exists($cvPath),
            404,
            'CV PDF has not been uploaded yet.',
        );

        return Storage::disk('public')->download($cvPath, basename($cvPath), [
            'Content-Type' => 'application/pdf',
        ]);
    }
}
