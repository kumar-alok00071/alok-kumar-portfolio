@extends('layouts.app')

@section('title', $project->title.' — Case Study | '.config('portfolio.name'))
@section('description', $project->summary)
@section('canonical', route('projects.show', $project))
@section('og_title', $project->title.' — Case Study')
@section('og_description', $project->summary)
@section('og_type', 'article')

@section('content')
    <div class="min-h-screen">
        <header class="border-b border-black/[0.06] bg-paper/95 backdrop-blur dark:border-white/10 dark:bg-[#111513]/95">
            <div class="mx-auto flex max-w-4xl items-center justify-between px-5 py-4 sm:px-8">
                <a class="inline-flex items-center gap-2 text-sm font-semibold text-ink hover:text-[#698c2b] dark:text-white dark:hover:text-accent" href="{{ route('home') }}#projects">
                    &larr; Back to portfolio
                </a>
                <a class="rounded-full border border-black/10 px-4 py-1.5 text-xs font-semibold text-ink hover:bg-black/5 dark:border-white/15 dark:text-white dark:hover:bg-white/10" href="{{ route('resume') }}">
                    Resume
                </a>
            </div>
        </header>

        <main class="mx-auto max-w-4xl px-5 py-12 sm:px-8 sm:py-16">
            <div class="mb-8 flex flex-wrap items-center gap-2 text-[11px] font-semibold uppercase tracking-[0.16em]">
                <span class="text-[#698c2b] dark:text-accent">{{ $project->category }}</span>
                <span class="text-black/20 dark:text-white/20">/</span>
                <span class="rounded-full bg-[#eef1e9] px-2.5 py-1 text-ink/70 dark:bg-white/10 dark:text-white/75">{{ $project->status }}</span>
                <span class="rounded-full border border-black/10 px-2.5 py-1 text-muted dark:border-white/15 dark:text-[#a1aaa3]">{{ ucfirst($project->contribution_type) }} work</span>
            </div>

            <h1 class="text-3xl font-semibold tracking-[-0.04em] sm:text-5xl">{{ $project->title }}</h1>
            <p class="mt-5 max-w-3xl text-base leading-8 text-muted dark:text-[#b4bdb6]">{{ $project->summary }}</p>

            <div class="mt-8 grid gap-4 rounded-2xl border border-black/[0.07] bg-white p-5 dark:border-white/10 dark:bg-white/[0.035] sm:grid-cols-3">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-muted dark:text-[#89928b]">Role</p>
                    <p class="mt-1.5 text-sm font-medium">{{ $project->role }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-muted dark:text-[#89928b]">Contribution</p>
                    <p class="mt-1.5 text-sm font-medium">{{ ucfirst($project->contribution_type) }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-muted dark:text-[#89928b]">Links</p>
                    <div class="mt-1.5 flex flex-wrap gap-3 text-sm font-medium">
                        @if ($project->demo_url)
                            <a class="underline decoration-[#9ab553] underline-offset-4 hover:text-[#698c2b] dark:hover:text-accent" href="{{ $project->demo_url }}" target="_blank" rel="noopener noreferrer">Live demo</a>
                        @endif
                        @if ($project->repository_url)
                            <a class="underline decoration-[#9ab553] underline-offset-4 hover:text-[#698c2b] dark:hover:text-accent" href="{{ $project->repository_url }}" target="_blank" rel="noopener noreferrer">Repository</a>
                        @endif
                        @if (! $project->demo_url && ! $project->repository_url)
                            <span class="text-xs text-muted dark:text-[#89928b]">No public link listed</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="mt-10 space-y-10">
                @if ($project->problem)
                    <section>
                        <h2 class="text-xl font-semibold tracking-tight">Business problem</h2>
                        <p class="mt-3 text-sm leading-7 text-ink/80 dark:text-[#c5cdc6]">{{ $project->problem }}</p>
                    </section>
                @endif

                @if (! empty($project->objectives))
                    <section>
                        <h2 class="text-xl font-semibold tracking-tight">Project objectives</h2>
                        <ul class="mt-3 list-disc space-y-2 pl-5 text-sm leading-7 text-ink/80 dark:text-[#c5cdc6]">
                            @foreach ($project->objectives as $objective)
                                <li>{{ $objective }}</li>
                            @endforeach
                        </ul>
                    </section>
                @endif

                @if (! empty($project->responsibilities))
                    <section>
                        <h2 class="text-xl font-semibold tracking-tight">My responsibilities &amp; contribution</h2>
                        <ul class="mt-3 list-disc space-y-2 pl-5 text-sm leading-7 text-ink/80 dark:text-[#c5cdc6]">
                            @foreach ($project->responsibilities as $responsibility)
                                <li>{{ $responsibility }}</li>
                            @endforeach
                        </ul>
                    </section>
                @endif

                @if ($project->architecture)
                    <section>
                        <h2 class="text-xl font-semibold tracking-tight">Architecture &amp; system design</h2>
                        <p class="mt-3 text-sm leading-7 text-ink/80 dark:text-[#c5cdc6]">{{ $project->architecture }}</p>
                    </section>
                @endif

                <section>
                    <h2 class="text-xl font-semibold tracking-tight">Technology stack</h2>
                    <div class="mt-3 flex flex-wrap gap-2">
                        @foreach ($project->technologies as $technology)
                            <span class="rounded-full border border-black/10 bg-white px-3 py-1.5 text-xs font-medium text-ink/80 dark:border-white/10 dark:bg-white/[0.05] dark:text-[#d0d7d1]">{{ $technology }}</span>
                        @endforeach
                    </div>
                </section>

                @if (! empty($project->features))
                    <section>
                        <h2 class="text-xl font-semibold tracking-tight">Key features implemented</h2>
                        <ul class="mt-3 list-disc space-y-2 pl-5 text-sm leading-7 text-ink/80 dark:text-[#c5cdc6]">
                            @foreach ($project->features as $feature)
                                <li>{{ $feature }}</li>
                            @endforeach
                        </ul>
                    </section>
                @endif

                @if ($project->decisions)
                    <section>
                        <h2 class="text-xl font-semibold tracking-tight">Technical decisions &amp; trade-offs</h2>
                        <p class="mt-3 text-sm leading-7 text-ink/80 dark:text-[#c5cdc6]">{{ $project->decisions }}</p>
                    </section>
                @endif

                @if ($project->outcome)
                    <section>
                        <h2 class="text-xl font-semibold tracking-tight">Outcome &amp; evidence</h2>
                        <p class="mt-3 text-sm leading-7 text-ink/80 dark:text-[#c5cdc6]">{{ $project->outcome }}</p>
                    </section>
                @endif

                @if ($project->lessons_learned)
                    <section>
                        <h2 class="text-xl font-semibold tracking-tight">Lessons learned</h2>
                        <p class="mt-3 text-sm leading-7 text-ink/80 dark:text-[#c5cdc6]">{{ $project->lessons_learned }}</p>
                    </section>
                @endif

                @if ($project->confidentiality_notes)
                    <section class="rounded-2xl bg-[#eef1e9] p-5 text-xs leading-6 text-muted dark:bg-white/[0.05] dark:text-[#a1aaa3]">
                        <strong class="font-semibold text-ink dark:text-white">Confidentiality note:</strong> {{ $project->confidentiality_notes }}
                    </section>
                @endif
            </div>

            @if ($relatedProjects->isNotEmpty())
                <section class="mt-14 border-t border-black/[0.07] pt-10 dark:border-white/10">
                    <h2 class="text-lg font-semibold tracking-tight">More projects</h2>
                    <div class="mt-5 grid gap-4 sm:grid-cols-2">
                        @foreach ($relatedProjects as $related)
                            <a class="block rounded-2xl border border-black/[0.07] bg-white p-5 transition hover:-translate-y-0.5 hover:shadow-md dark:border-white/10 dark:bg-white/[0.035]" href="{{ route('projects.show', $related) }}">
                                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#698c2b] dark:text-accent">{{ $related->category }}</p>
                                <h3 class="mt-1.5 text-base font-semibold">{{ $related->title }}</h3>
                                <p class="mt-1.5 text-xs leading-5 text-muted dark:text-[#a1aaa3]">{{ $related->summary }}</p>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif
        </main>
    </div>
@endsection
