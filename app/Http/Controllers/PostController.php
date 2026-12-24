<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $selectedCategory = trim((string) $request->query('category', ''));

        $categories = Post::query()
            ->where('published', true)
            ->orderBy('category')
            ->distinct()
            ->pluck('category');

        $posts = Post::query()
            ->where('published', true)
            ->when($selectedCategory !== '', fn ($query) => $query->where('category', $selectedCategory))
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->get();

        return view('blog.index', [
            'posts' => $posts,
            'categories' => $categories,
            'selectedCategory' => $selectedCategory,
        ]);
    }

    public function show(Post $post): View
    {
        abort_unless($post->published, 404);

        $relatedPosts = Post::query()
            ->where('published', true)
            ->whereKeyNot($post->id)
            ->orderByDesc('published_at')
            ->limit(2)
            ->get();

        return view('blog.show', [
            'post' => $post,
            'renderedBody' => $post->renderedBody(),
            'relatedPosts' => $relatedPosts,
        ]);
    }

    public function feed(): Response
    {
        $posts = Post::query()
            ->where('published', true)
            ->orderByDesc('published_at')
            ->limit(20)
            ->get();

        $xml = view('blog.feed', [
            'posts' => $posts,
        ])->render();

        return response($xml, 200, [
            'Content-Type' => 'application/rss+xml; charset=UTF-8',
        ]);
    }
}
