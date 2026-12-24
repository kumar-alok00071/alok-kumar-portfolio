@extends('layouts.app')

@section('title', 'Currently Building — '.config('portfolio.name'))
@section('description', 'Build-in-public progress log covering architecture, prototypes, MVPs, and lessons learned.')
@section('canonical', route('building.index'))

@section('content')
    <div class="min-h-screen">
        <header class="border-b border-black/[0.06] bg-paper/95 backdrop-blur dark:border-white/10 dark:bg-[#111513]/95">
            <div class="mx-auto flex max-w-4xl items-center justify-between gap-4 px-5 py-4 sm:px-8">
                <a class="text-sm font-semibold text-ink hover:text-[#698c2b] dark:text-white dark:hover:text-accent" href="{{ route('home') }}">
                    &larr; Portfolio
                </a>
                <nav aria-label="Section links" class="flex items-center gap-4 text-xs font-semibold text-muted dark:text-[#a1aaa3]">
                    <a class="hover:text-ink dark:hover:text-white" href="{{ route('blog.index') }}">Writing</a>
                    <a class="hover:text-ink dark:hover:text-white" href="{{ route('products.index') }}">Products</a>
                    <a class="text-ink dark:text-white" href="{{ route('building.index') }}">Building</a>
                </nav>
            </div>
        </header>

        <main class="mx-auto max-w-4xl px-5 py-12 sm:px-8 sm:py-16">
            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#698c2b] dark:text-accent">Build in public</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-[-0.04em] sm:text-4xl">Currently building</h1>
            <p class="mt-3 max-w-2xl text-sm leading-7 text-muted dark:text-[#b4bdb6]">
                A transparent log tracking active builds from idea and architecture through prototype, MVP, testing, and production.
            </p>

            <div class="mt-8 flex flex-wrap items-center gap-2 rounded-2xl border border-black/[0.07] bg-white p-4 text-[11px] font-semibold uppercase tracking-[0.12em] text-muted dark:border-white/10 dark:bg-white/[0.035] dark:text-[#a1aaa3]">
                @foreach ($stages as $index => $stage)
                    <span>{{ $stage }}</span>
                    @if ($index < count($stages) - 1)
                        <span class="text-black/20 dark:text-white/20">&rarr;</span>
                    @endif
                @endforeach
            </div>

            @if ($updates->isNotEmpty())
                <div class="mt-8 space-y-4">
                    @foreach ($updates as $update)
                        <article class="rounded-2xl border border-black/[0.07] bg-white p-6 dark:border-white/10 dark:bg-white/[0.035]">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="rounded-full bg-[#eaf4d2] px-3 py-1 text-[10px] font-semibold uppercase tracking-[0.12em] text-[#55771e] dark:bg-accent/15 dark:text-accent">{{ $update->stage }}</span>
                                @if ($update->published_at)
                                    <span class="text-xs text-muted dark:text-[#89928b]">{{ $update->published_at->format('M j, Y') }}</span>
                                @endif
                            </div>
                            <h2 class="mt-3 text-lg font-semibold tracking-tight">{{ $update->title }}</h2>
                            <p class="mt-2 text-sm leading-6 text-muted dark:text-[#b4bdb6]">{{ $update->summary }}</p>
                            @if ($update->details)
                                <p class="mt-3 text-sm leading-6 text-ink/80 dark:text-[#c5cdc6]">{{ $update->details }}</p>
                            @endif
                        </article>
                    @endforeach
                </div>
            @else
                <div class="mt-8 rounded-2xl border border-dashed border-black/15 p-8 text-sm text-muted dark:border-white/15 dark:text-[#a1aaa3]">
                    No build-in-public updates published yet. Add progress notes to the <code class="font-mono text-xs">build_updates</code> table as you ship.
                </div>
            @endif
        </main>
    </div>
@endsection
