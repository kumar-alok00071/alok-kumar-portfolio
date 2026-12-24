<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Project;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $projects = Project::query()
            ->where('published', true)
            ->orderBy('sort_order')
            ->get(['slug', 'updated_at']);

        $posts = Post::query()
            ->where('published', true)
            ->orderByDesc('published_at')
            ->get(['slug', 'updated_at']);

        $xml = view('sitemap', [
            'projects' => $projects,
            'posts' => $posts,
        ])->render();

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }
}
