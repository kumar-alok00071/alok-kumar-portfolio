@extends('layouts.app')

@section('title', $post->title.' — '.config('portfolio.name'))
@section('description', $post->excerpt)
@section('canonical', route('blog.show', $post))
@section('og_title', $post->title)
@section('og_description', $post->excerpt)
@section('og_type', 'article')

@section('content')
    <div class="min-h-screen">
        <header class="border-b border-black/[0.06] bg-paper/95 backdrop-blur dark:border-white/10 dark:bg-[#111513]/95">
            <div class="mx-auto flex max-w-3xl items-center justify-between px-5 py-4 sm:px-8">
                <a class="text-sm font-semibold text-ink hover:text-[#698c2b] dark:text-white dark:hover:text-accent" href="{{ route('blog.index') }}">
                    &larr; All articles
                </a>
                <a class="text-xs font-semibold text-muted hover:text-ink dark:text-[#a1aaa3] dark:hover:text-white" href="{{ route('blog.feed') }}">
                    RSS
                </a>
            </div>
        </header>

        <main class="mx-auto max-w-3xl px-5 py-12 sm:px-8 sm:py-16">
            <div class="flex flex-wrap items-center gap-3 text-[11px] font-semibold uppercase tracking-[0.16em]">
                <span class="text-[#698c2b] dark:text-accent">{{ $post->category }}</span>
                <span class="text-black/20 dark:text-white/20">/</span>
                <span class="text-muted dark:text-[#89928b]">{{ $post->reading_time_minutes }} min read</span>
                @if ($post->published_at)
                    <span class="text-black/20 dark:text-white/20">/</span>
                    <span class="text-muted dark:text-[#89928b]">{{ $post->published_at->format('M j, Y') }}</span>
                @endif
            </div>

            <h1 class="mt-3 text-3xl font-semibold tracking-[-0.04em] sm:text-4xl">{{ $post->title }}</h1>
            <p class="mt-4 text-base leading-7 text-muted dark:text-[#b4bdb6]">{{ $post->excerpt }}</p>

            <article class="prose prose-sm mt-10 max-w-none space-y-4 leading-7 text-ink/85 dark:text-[#d0d7d1] [&_h2]:mt-8 [&_h2]:text-xl [&_h2]:font-semibold [&_h2]:tracking-tight [&_h2]:text-ink dark:[&_h2]:text-white [&_h3]:mt-6 [&_h3]:text-lg [&_h3]:font-semibold [&_li]:ml-5 [&_li]:list-disc [&_p]:text-sm [&_p]:leading-7">
                {!! $renderedBody !!}
            </article>

            @if (! empty($post->tags))
                <div class="mt-10 flex flex-wrap gap-2 border-t border-black/[0.07] pt-6 dark:border-white/10">
                    @foreach ($post->tags as $tag)
                        <span class="rounded-full border border-black/10 px-3 py-1 text-xs text-muted dark:border-white/15 dark:text-[#b3bcb5]">{{ $tag }}</span>
                    @endforeach
                </div>
            @endif

            @if ($relatedPosts->isNotEmpty())
                <section class="mt-12 border-t border-black/[0.07] pt-8 dark:border-white/10">
                    <h2 class="text-lg font-semibold">More writing</h2>
                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        @foreach ($relatedPosts as $related)
                            <a class="block rounded-2xl border border-black/[0.07] bg-white p-4 hover:shadow-md dark:border-white/10 dark:bg-white/[0.035]" href="{{ route('blog.show', $related) }}">
                                <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#698c2b] dark:text-accent">{{ $related->category }}</p>
                                <h3 class="mt-1 text-sm font-semibold">{{ $related->title }}</h3>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif
        </main>
    </div>
@endsection
