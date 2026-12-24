<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Contracts\View\View;

class ProjectController extends Controller
{
    public function show(Project $project): View
    {
        abort_unless($project->published, 404);

        $relatedProjects = Project::query()
            ->where('published', true)
            ->whereKeyNot($project->id)
            ->orderBy('sort_order')
            ->limit(2)
            ->get();

        return view('projects.show', [
            'project' => $project,
            'relatedProjects' => $relatedProjects,
        ]);
    }
}
