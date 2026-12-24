@extends('layouts.app')

@section('title', 'Resume — '.config('portfolio.name'))
@section('description', 'Resume overview for '.config('portfolio.name').', India-based Full Stack and AI Application Developer open to remote opportunities with Australian companies.')
@section('canonical', route('resume'))

@section('content')
    <div class="min-h-screen">
        <header class="border-b border-black/[0.06] bg-paper/95 backdrop-blur print:hidden dark:border-white/10 dark:bg-[#111513]/95">
            <div class="mx-auto flex max-w-4xl items-center justify-between px-5 py-4 sm:px-8">
                <a class="text-sm font-semibold text-ink hover:text-[#698c2b] dark:text-white dark:hover:text-accent" href="{{ route('home') }}">
                    &larr; Back to portfolio
                </a>
                <div class="flex items-center gap-3">
                    @if ($cvAvailable)
                        <a class="rounded-full bg-ink px-4 py-2 text-xs font-semibold text-white hover:bg-[#2a3832] dark:bg-accent dark:text-ink" href="{{ route('cv.download') }}">
                            Download PDF
                        </a>
                    @endif
                    <button class="rounded-full border border-black/10 px-4 py-2 text-xs font-semibold text-ink hover:bg-black/5 dark:border-white/15 dark:text-white dark:hover:bg-white/10" type="button" onclick="window.print()">
                        Print
                    </button>
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-4xl px-5 py-12 sm:px-8 sm:py-14">
            <div class="border-b border-black/[0.08] pb-8 dark:border-white/10">
                <h1 class="text-3xl font-semibold tracking-[-0.04em] sm:text-4xl">{{ config('portfolio.name') }}</h1>
                <p class="mt-2 text-base font-medium text-[#698c2b] dark:text-accent">{{ config('portfolio.title') }}</p>
                <p class="mt-4 max-w-2xl text-sm leading-7 text-muted dark:text-[#b4bdb6]">{{ config('portfolio.summary') }}</p>
                <div class="mt-5 flex flex-wrap gap-x-5 gap-y-2 text-xs text-muted dark:text-[#a1aaa3]">
                    <span>Based in {{ config('portfolio.location') }}</span>
                    @if (config('portfolio.public_email'))
                        <a class="underline underline-offset-4 hover:text-ink dark:hover:text-white" href="mailto:{{ config('portfolio.public_email') }}">{{ config('portfolio.public_email') }}</a>
                    @endif
                    @if (config('portfolio.linkedin_url'))
                        <a class="underline underline-offset-4 hover:text-ink dark:hover:text-white" href="{{ config('portfolio.linkedin_url') }}" target="_blank" rel="noopener noreferrer">LinkedIn</a>
                    @endif
                    @if (config('portfolio.github_url'))
                        <a class="underline underline-offset-4 hover:text-ink dark:hover:text-white" href="{{ config('portfolio.github_url') }}" target="_blank" rel="noopener noreferrer">GitHub</a>
                    @endif
                    @if (config('portfolio.cv_updated_at'))
                        <span>Last updated: {{ config('portfolio.cv_updated_at') }}</span>
                    @endif
                </div>
                @if (! $cvAvailable)
                    <p class="mt-5 rounded-xl bg-[#eef1e9] px-4 py-3 text-xs text-muted print:hidden dark:bg-white/[0.05] dark:text-[#a1aaa3]">
                        A downloadable PDF version of this CV has not been uploaded yet. Place the verified PDF at <code class="font-mono">storage/app/public/{{ config('portfolio.cv_path') }}</code> to enable the download link.
                    </p>
                @endif
            </div>

            <section class="mt-10">
                <h2 class="text-sm font-bold uppercase tracking-[0.18em] text-[#698c2b] dark:text-accent">Remote availability</h2>
                <p class="mt-3 text-sm leading-7 text-ink/80 dark:text-[#c5cdc6]">{{ config('portfolio.remote_note') }}</p>
            </section>

            <section class="mt-10">
                <h2 class="text-sm font-bold uppercase tracking-[0.18em] text-[#698c2b] dark:text-accent">Experience</h2>
                @if ($experiences->isNotEmpty())
                    <div class="mt-4 space-y-6">
                        @foreach ($experiences as $experience)
                            <article class="rounded-2xl border border-black/[0.07] bg-white p-5 dark:border-white/10 dark:bg-white/[0.035]">
                                <div class="flex flex-wrap items-baseline justify-between gap-2">
                                    <h3 class="text-base font-semibold">{{ $experience->role }} · {{ $experience->organization }}</h3>
                                    <span class="text-xs text-muted dark:text-[#a1aaa3]">
                                        {{ $experience->start_date->format('M Y') }} – {{ $experience->is_current ? 'Present' : ($experience->end_date?->format('M Y') ?? 'Present') }}
                                    </span>
                                </div>
                                <p class="mt-1 text-xs text-muted dark:text-[#89928b]">{{ $experience->engagement_type }}</p>
                                @if ($experience->summary)
                                    <p class="mt-3 text-sm leading-6 text-ink/80 dark:text-[#c5cdc6]">{{ $experience->summary }}</p>
                                @endif
                                @if (! empty($experience->responsibilities))
                                    <ul class="mt-3 list-disc space-y-1 pl-5 text-sm leading-6 text-ink/80 dark:text-[#c5cdc6]">
                                        @foreach ($experience->responsibilities as $item)
                                            <li>{{ $item }}</li>
                                        @endforeach
                                    </ul>
                                @endif
                            </article>
                        @endforeach
                    </div>
                @else
                    <p class="mt-3 text-sm leading-6 text-muted dark:text-[#a1aaa3]">Verified employment history has not been added yet.</p>
                @endif
            </section>

            <section class="mt-10">
                <h2 class="text-sm font-bold uppercase tracking-[0.18em] text-[#698c2b] dark:text-accent">Technical skills</h2>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    @foreach ($skillsByCategory as $category => $skills)
                        <div class="rounded-2xl border border-black/[0.07] bg-white p-4 dark:border-white/10 dark:bg-white/[0.035]">
                            <h3 class="text-xs font-semibold uppercase tracking-[0.14em] text-muted dark:text-[#a1aaa3]">{{ $category }}</h3>
                            <p class="mt-2 text-sm text-ink/85 dark:text-[#d0d7d1]">{{ $skills->pluck('name')->join(', ') }}</p>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="mt-10">
                <h2 class="text-sm font-bold uppercase tracking-[0.18em] text-[#698c2b] dark:text-accent">Selected projects</h2>
                <div class="mt-4 space-y-4">
                    @foreach ($projects as $project)
                        <div class="rounded-2xl border border-black/[0.07] bg-white p-5 dark:border-white/10 dark:bg-white/[0.035]">
                            <div class="flex flex-wrap items-baseline justify-between gap-2">
                                <a class="text-base font-semibold underline-offset-4 hover:underline" href="{{ route('projects.show', $project) }}">{{ $project->title }}</a>
                                <span class="text-xs text-muted dark:text-[#a1aaa3]">{{ $project->category }}</span>
                            </div>
                            <p class="mt-2 text-sm leading-6 text-muted dark:text-[#b4bdb6]">{{ $project->summary }}</p>
                            <p class="mt-2 text-xs text-ink/70 dark:text-[#c2cbc4]"><strong>Role:</strong> {{ $project->role }}</p>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="mt-10">
                <h2 class="text-sm font-bold uppercase tracking-[0.18em] text-[#698c2b] dark:text-accent">Education &amp; credentials</h2>
                <article class="mt-4 rounded-2xl border border-black/[0.07] bg-white p-5 dark:border-white/10 dark:bg-white/[0.035]">
                    <div class="flex flex-wrap items-baseline justify-between gap-2">
                        <h3 class="text-base font-semibold">Bachelor of Technology (B.Tech), Electronics Engineering</h3>
                        <span class="text-xs text-muted dark:text-[#a1aaa3]">2008 – 2012</span>
                    </div>
                    <p class="mt-1 text-xs text-muted dark:text-[#89928b]">West Bengal University of Technology, Kolkata, India</p>
                    <ul class="mt-3 list-disc space-y-1 pl-5 text-sm leading-6 text-ink/80 dark:text-[#c5cdc6]">
                        <li>GATE M.Tech Qualified, 2013</li>
                        <li>Certificate of Excellence — IIT-BHU Techfest, &ldquo;ROBO-OPUS&rdquo;</li>
                    </ul>
                </article>
            </section>

            <section class="mt-10">
                <h2 class="text-sm font-bold uppercase tracking-[0.18em] text-[#698c2b] dark:text-accent">Additional information</h2>
                <div class="mt-4 rounded-2xl border border-black/[0.07] bg-white p-5 text-sm leading-7 text-ink/80 dark:border-white/10 dark:bg-white/[0.035] dark:text-[#c5cdc6]">
                    <p><strong>Languages:</strong> English, Hindi</p>
                    <p class="mt-1"><strong>Work preference:</strong> Full-time / part-time remote employee, based in India, for an Australia-based employer.</p>
                </div>
            </section>
        </main>
    </div>
@endsection
