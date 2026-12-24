<?php

namespace App\Http\Controllers;

use App\Services\KnowledgeSearchService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AskController extends Controller
{
    public function index(): View
    {
        return view('ask');
    }

    public function query(Request $request, KnowledgeSearchService $searchService): JsonResponse
    {
        $validated = $request->validate([
            'question' => ['required', 'string', 'min:2', 'max:400'],
        ]);

        return response()->json($searchService->ask($validated['question']));
    }
}
