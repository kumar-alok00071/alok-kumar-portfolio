@extends('layouts.app')

@section('title', 'Writing & Technical Notes — '.config('portfolio.name'))
@section('description', 'Articles and notes on Laravel, Vue, SaaS architecture, AI applications, and business automation by '.config('portfolio.name').'.')
@section('canonical', route('blog.index'))

@section('content')
    <div class="min-h-screen">
        <header class="border-b border-black/[0.06] bg-paper/95 backdrop-blur dark:border-white/10 dark:bg-[#111513]/95">
            <div class="mx-auto flex max-w-4xl items-center justify-between gap-4 px-5 py-4 sm:px-8">
                <a class="text-sm font-semibold text-ink hover:text-[#698c2b] dark:text-white dark:hover:text-accent" href="{{ route('home') }}">
                    &larr; Portfolio
                </a>
                <nav aria-label="Section links" class="flex items-center gap-4 text-xs font-semibold text-muted dark:text-[#a1aaa3]">
                    <a class="text-ink dark:text-white" href="{{ route('blog.index') }}">Writing</a>
                    <a class="hover:text-ink dark:hover:text-white" href="{{ route('products.index') }}">Products</a>
                    <a class="hover:text-ink dark:hover:text-white" href="{{ route('building.index') }}">Building</a>
                    <a class="hover:text-ink dark:hover:text-white" href="{{ route('blog.feed') }}">RSS</a>
                </nav>
            </div>
        </header>

        <main class="mx-auto max-w-4xl px-5 py-12 sm:px-8 sm:py-16">
            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#698c2b] dark:text-accent">Writing</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-[-0.04em] sm:text-4xl">Technical articles &amp; notes</h1>
            <p class="mt-3 max-w-2xl text-sm leading-7 text-muted dark:text-[#b4bdb6]">
                Practical write-ups on AI applications, software architecture, SaaS systems, and lessons from building real products.
            </p>

            @if ($categories->isNotEmpty())
                <div class="mt-7 flex flex-wrap gap-2">
                    <a
                        class="rounded-full px-4 py-1.5 text-xs font-semibold transition {{ $selectedCategory === '' ? 'bg-ink text-white dark:bg-accent dark:text-ink' : 'border border-black/10 text-muted hover:bg-black/[0.04] dark:border-white/15 dark:text-[#a1aaa3]' }}"
                        href="{{ route('blog.index') }}"
                    >All</a>
                    @foreach ($categories as $category)
                        <a
                            class="rounded-full px-4 py-1.5 text-xs font-semibold transition {{ $selectedCategory === $category ? 'bg-ink text-white dark:bg-accent dark:text-ink' : 'border border-black/10 text-muted hover:bg-black/[0.04] dark:border-white/15 dark:text-[#a1aaa3]' }}"
                            href="{{ route('blog.index', ['category' => $category]) }}"
                        >{{ $category }}</a>
                    @endforeach
                </div>
            @endif

            @if ($posts->isNotEmpty())
                <div class="mt-8 space-y-5">
                    @foreach ($posts as $post)
                        <article class="rounded-2xl border border-black/[0.07] bg-white p-6 transition hover:-translate-y-0.5 hover:shadow-md dark:border-white/10 dark:bg-white/[0.035]">
                            <div class="flex flex-wrap items-center gap-3 text-[11px] font-semibold uppercase tracking-[0.14em]">
                                <span class="text-[#698c2b] dark:text-accent">{{ $post->category }}</span>
                                <span class="text-black/20 dark:text-white/20">/</span>
                                <span class="text-muted dark:text-[#89928b]">{{ $post->reading_time_minutes }} min read</span>
                                @if ($post->published_at)
                                    <span class="text-black/20 dark:text-white/20">/</span>
                                    <span class="text-muted dark:text-[#89928b]">{{ $post->published_at->format('M j, Y') }}</span>
                                @endif
                            </div>
                            <h2 class="mt-2.5 text-xl font-semibold tracking-tight">
                                <a class="hover:text-[#698c2b] dark:hover:text-accent" href="{{ route('blog.show', $post) }}">{{ $post->title }}</a>
                            </h2>
                            <p class="mt-2 text-sm leading-6 text-muted dark:text-[#b4bdb6]">{{ $post->excerpt }}</p>
                            @if (! empty($post->tags))
                                <div class="mt-4 flex flex-wrap gap-2">
                                    @foreach ($post->tags as $tag)
                                        <span class="rounded-full border border-black/[0.07] px-2.5 py-1 text-[10px] text-muted dark:border-white/10 dark:text-[#b3bcb5]">{{ $tag }}</span>
                                    @endforeach
                                </div>
                            @endif
                        </article>
                    @endforeach
                </div>
            @else
                <div class="mt-8 rounded-2xl border border-dashed border-black/15 p-8 text-sm text-muted dark:border-white/15 dark:text-[#a1aaa3]">
                    No articles have been published yet. Add verified posts to the <code class="font-mono text-xs">posts</code> table when ready.
                </div>
            @endif
        </main>
    </div>
@endsection
