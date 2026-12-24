<?php

namespace App\Http\Controllers;

use App\Models\BuildUpdate;
use Illuminate\Contracts\View\View;

class BuildUpdateController extends Controller
{
    public function __invoke(): View
    {
        $updates = BuildUpdate::query()
            ->where('published', true)
            ->orderBy('sort_order')
            ->orderByDesc('published_at')
            ->get();

        return view('building.index', [
            'updates' => $updates,
            'stages' => BuildUpdate::STAGES,
        ]);
    }
}
