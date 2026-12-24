@extends('layouts.app')

@section('title', 'Resume — '.config('portfolio.name'))
@section('description', 'Resume overview for '.config('portfolio.name').', AI Solutions Architect and Full-Stack Software Engineer (12+ years) open to remote roles with Australian companies.')
@section('canonical', route('resume'))

@section('content')
    <div class="min-h-screen bg-paper text-ink dark:bg-[#111513] dark:text-[#edf1e9] print:bg-white print:text-black">
        <header class="sticky top-0 z-20 border-b border-black/[0.06] bg-paper/95 backdrop-blur print:hidden dark:border-white/10 dark:bg-[#111513]/95">
            <div class="mx-auto flex max-w-4xl flex-wrap items-center justify-between gap-3 px-5 py-4 sm:px-8">
                <a class="text-sm font-semibold text-ink hover:text-[#698c2b] dark:text-white dark:hover:text-accent" href="{{ route('home') }}">
                    &larr; Back to portfolio
                </a>
                <div class="flex flex-wrap items-center gap-2.5">
                    @if ($cvAvailable)
                        <a class="inline-flex items-center gap-2 rounded-full bg-ink px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#2a3832] dark:bg-accent dark:text-ink dark:hover:bg-[#e1ff84]" href="{{ route('cv.download') }}">
                            Download PDF
                        </a>
                    @endif
                    <button class="rounded-full border border-black/10 px-4 py-2 text-xs font-semibold text-ink transition hover:bg-black/5 dark:border-white/15 dark:text-white dark:hover:bg-white/10" type="button" onclick="window.print()">
                        Print
                    </button>
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-4xl px-5 py-10 sm:px-8 sm:py-12 print:max-w-none print:px-0 print:py-0">
            {{-- Header --}}
            <header class="flex flex-col gap-5 border-b border-black/[0.1] pb-8 sm:flex-row sm:items-center dark:border-white/10 print:border-neutral-300 print:pb-5">
                <img
                    src="{{ asset('images/alok-kumar.jpg') }}"
                    alt="{{ config('portfolio.name') }} portrait"
                    class="h-24 w-24 shrink-0 rounded-2xl object-cover object-top ring-2 ring-accent/70 print:h-20 print:w-20 print:ring-neutral-300"
                >
                <div class="min-w-0 flex-1">
                    <h1 class="text-3xl font-bold tracking-[-0.04em] sm:text-4xl print:text-2xl">{{ config('portfolio.name') }}</h1>
                    <p class="mt-1.5 text-sm font-semibold uppercase tracking-[0.06em] text-[#698c2b] dark:text-accent print:text-neutral-700">{{ config('portfolio.title') }}</p>
                    <div class="mt-3 flex flex-wrap gap-x-5 gap-y-1.5 text-xs text-muted dark:text-[#a1aaa3] print:text-neutral-600">
                        <span>{{ config('portfolio.location') }}</span>
                        @if (config('portfolio.public_email'))
                            <a class="underline underline-offset-4 hover:text-ink dark:hover:text-white" href="mailto:{{ config('portfolio.public_email') }}">{{ config('portfolio.public_email') }}</a>
                        @endif
                        @if (config('portfolio.github_url'))
                            <a class="underline underline-offset-4 hover:text-ink dark:hover:text-white" href="{{ config('portfolio.github_url') }}" target="_blank" rel="noopener noreferrer">GitHub: {{ basename(config('portfolio.github_url')) }}</a>
                        @endif
                        @if (config('portfolio.linkedin_url'))
                            <a class="underline underline-offset-4 hover:text-ink dark:hover:text-white" href="{{ config('portfolio.linkedin_url') }}" target="_blank" rel="noopener noreferrer">LinkedIn</a>
                        @endif
                    </div>
                    <p class="mt-2.5 text-xs italic text-muted dark:text-[#98a39b] print:text-neutral-600">
                        Seeking full-time / part-time remote employment with an Australia-based employer, working from India.
                    </p>
                </div>
            </header>

            {{-- Summary --}}
            <section class="mt-8 print:mt-5">
                <h2 class="text-xs font-bold uppercase tracking-[0.18em] text-[#698c2b] dark:text-accent print:text-neutral-800">Professional Summary</h2>
                <p class="mt-3 text-sm leading-7 text-ink/85 dark:text-[#cfd6d0] print:text-neutral-800">
                    Senior Full-Stack Software Engineer and Technical Lead with <strong>12+ years</strong> of professional experience across web applications,
                    SaaS products, enterprise systems, and business automation. Advanced in PHP/Laravel, with intermediate React/Next.js capability
                    and hands-on experience building AI-enabled applications through API integrations. Experienced in client requirement analysis,
                    backend and API development, application architecture, delivery coordination, and deployment. Has managed and coordinated teams of
                    <strong>5–10 people</strong>. Product and domain experience includes real estate portals and CRM, ERP, education/LMS, eCommerce,
                    messaging, and workflow automation.
                </p>
            </section>

            {{-- Technical Skills --}}
            <section class="mt-9 print:mt-5">
                <h2 class="text-xs font-bold uppercase tracking-[0.18em] text-[#698c2b] dark:text-accent print:text-neutral-800">Technical Skills</h2>
                <div class="mt-4 grid gap-3 sm:grid-cols-2 print:gap-2">
                    @foreach ($skillsByCategory as $category => $skills)
                        <div class="break-inside-avoid rounded-2xl border border-black/[0.07] bg-white p-4 dark:border-white/10 dark:bg-white/[0.035] print:rounded-lg print:border-neutral-300 print:bg-white print:p-3">
                            <h3 class="text-[11px] font-bold uppercase tracking-[0.12em] text-muted dark:text-[#a1aaa3] print:text-neutral-700">{{ $category }}</h3>
                            <p class="mt-1.5 text-sm leading-6 text-ink/85 dark:text-[#d0d7d1] print:text-neutral-900">{{ $skills->pluck('name')->join(', ') }}</p>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- Selected Project Domains (from Resume) --}}
            <section class="mt-9 print:mt-5">
                <h2 class="text-xs font-bold uppercase tracking-[0.18em] text-[#698c2b] dark:text-accent print:text-neutral-800">Selected Projects &amp; Solution Areas</h2>
                <div class="mt-4 space-y-3 print:space-y-2">
                    <article class="break-inside-avoid rounded-2xl border border-black/[0.07] bg-white p-5 dark:border-white/10 dark:bg-white/[0.035] print:rounded-lg print:border-neutral-300 print:bg-white print:p-3">
                        <div class="flex flex-wrap items-baseline justify-between gap-2">
                            <h3 class="text-sm font-semibold sm:text-base">Real Estate Portal &amp; Property CRM</h3>
                            <span class="text-xs text-muted dark:text-[#a1aaa3]">Client project / delivery experience</span>
                        </div>
                        <p class="mt-2 text-sm leading-6 text-ink/80 dark:text-[#c5cdc6]">Property discovery, listings, lead follow-up, agent/broker workflows, and portal-to-CRM operations using PHP/Laravel, relational data, and REST APIs.</p>
                        <p class="mt-1.5 text-xs text-muted dark:text-[#a1aaa3]"><strong>Contribution:</strong> Client requirement analysis, solution planning, and software delivery.</p>
                    </article>
                    <article class="break-inside-avoid rounded-2xl border border-black/[0.07] bg-white p-5 dark:border-white/10 dark:bg-white/[0.035] print:rounded-lg print:border-neutral-300 print:bg-white print:p-3">
                        <div class="flex flex-wrap items-baseline justify-between gap-2">
                            <h3 class="text-sm font-semibold sm:text-base">Enterprise ERP &amp; Business Management Systems</h3>
                            <span class="text-xs text-muted dark:text-[#a1aaa3]">Client solution development experience</span>
                        </div>
                        <p class="mt-2 text-sm leading-6 text-ink/80 dark:text-[#c5cdc6]">Sales and purchase processes, inventory, finance workflows, approvals, reporting, and operational management (including packaging and corrugation ERP domains).</p>
                        <p class="mt-1.5 text-xs text-muted dark:text-[#a1aaa3]"><strong>Contribution:</strong> Translating operational requirements into Laravel/PHP modules, workflows, and delivery tasks.</p>
                    </article>
                    <article class="break-inside-avoid rounded-2xl border border-black/[0.07] bg-white p-5 dark:border-white/10 dark:bg-white/[0.035] print:rounded-lg print:border-neutral-300 print:bg-white print:p-3">
                        <div class="flex flex-wrap items-baseline justify-between gap-2">
                            <h3 class="text-sm font-semibold sm:text-base">AI-Enabled Applications &amp; AI Calling Agent</h3>
                            <span class="text-xs text-muted dark:text-[#a1aaa3]">AI application work / solution initiative</span>
                        </div>
                        <p class="mt-2 text-sm leading-6 text-ink/80 dark:text-[#c5cdc6]">API-connected AI functionality using OpenAI integration, prompt design, and conversational workflow concepts, including calling-agent exploration for automated business follow-up.</p>
                        <p class="mt-1.5 text-xs text-muted dark:text-[#a1aaa3]"><strong>Contribution:</strong> AI API integration and application-level workflow design.</p>
                    </article>
                    <article class="break-inside-avoid rounded-2xl border border-black/[0.07] bg-white p-5 dark:border-white/10 dark:bg-white/[0.035] print:rounded-lg print:border-neutral-300 print:bg-white print:p-3">
                        <div class="flex flex-wrap items-baseline justify-between gap-2">
                            <h3 class="text-sm font-semibold sm:text-base">Business Automation &amp; SaaS Platforms</h3>
                            <span class="text-xs text-muted dark:text-[#a1aaa3]">Product architecture / development initiatives</span>
                        </div>
                        <p class="mt-2 text-sm leading-6 text-ink/80 dark:text-[#c5cdc6]">Modular SaaS and automation solutions across marketing operations, WhatsApp messaging, enterprise email/outreach, education management, and executive KPI dashboards.</p>
                        <p class="mt-1.5 text-xs text-muted dark:text-[#a1aaa3]"><strong>Contribution:</strong> Requirements decomposition, product architecture, module planning, and technical specification.</p>
                    </article>
                </div>

                @if ($projects->isNotEmpty())
                    <div class="mt-4 space-y-3 print:hidden">
                        @foreach ($projects as $project)
                            <div class="rounded-2xl border border-dashed border-black/15 bg-white/70 p-4 dark:border-white/15 dark:bg-white/[0.02]">
                                <div class="flex flex-wrap items-baseline justify-between gap-2">
                                    <a class="text-sm font-semibold underline decoration-[#9ab553] underline-offset-4 hover:text-[#698c2b] dark:hover:text-accent" href="{{ route('projects.show', $project) }}">Case study: {{ $project->title }} &rarr;</a>
                                    <span class="text-xs text-muted dark:text-[#a1aaa3]">{{ $project->category }}</span>
                                </div>
                                <p class="mt-1.5 text-xs leading-5 text-muted dark:text-[#b4bdb6]">{{ $project->summary }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            {{-- Experience --}}
            <section class="mt-9 print:mt-5">
                <h2 class="text-xs font-bold uppercase tracking-[0.18em] text-[#698c2b] dark:text-accent print:text-neutral-800">Professional Experience</h2>
                @if ($experiences->isNotEmpty())
                    <div class="mt-4 space-y-4 print:space-y-3">
                        @foreach ($experiences as $experience)
                            <article class="break-inside-avoid rounded-2xl border border-black/[0.07] bg-white p-5 dark:border-white/10 dark:bg-white/[0.035] print:rounded-lg print:border-neutral-300 print:bg-white print:p-3">
                                <div class="flex flex-wrap items-baseline justify-between gap-2">
                                    <div>
                                        <h3 class="text-base font-semibold">{{ $experience->role }}</h3>
                                        <p class="mt-0.5 text-xs font-medium text-[#698c2b] dark:text-accent print:text-neutral-700">{{ $experience->organization }} &middot; {{ $experience->engagement_type }}</p>
                                    </div>
                                    <span class="text-xs font-medium text-muted dark:text-[#a1aaa3] print:text-neutral-600">
                                        {{ $experience->start_date->format('M Y') }} – {{ $experience->is_current ? 'Present' : ($experience->end_date?->format('M Y') ?? 'Present') }}
                                    </span>
                                </div>
                                @if (! empty($experience->responsibilities))
                                    <ul class="mt-3 list-disc space-y-1 pl-5 text-sm leading-6 text-ink/80 dark:text-[#c5cdc6] print:text-neutral-800">
                                        @foreach ($experience->responsibilities as $item)
                                            <li>{{ $item }}</li>
                                        @endforeach
                                    </ul>
                                @endif
                                @if (! empty($experience->technologies))
                                    <div class="mt-3 flex flex-wrap gap-1.5 print:hidden">
                                        @foreach ($experience->technologies as $tech)
                                            <span class="rounded-full border border-black/[0.07] px-2.5 py-0.5 text-[10.5px] text-muted dark:border-white/10 dark:text-[#b3bcb5]">{{ $tech }}</span>
                                        @endforeach
                                    </div>
                                @endif
                            </article>
                        @endforeach
                    </div>
                @else
                    <p class="mt-3 text-sm leading-6 text-muted dark:text-[#a1aaa3]">Verified employment history has not been added yet.</p>
                @endif
            </section>

            {{-- Education & Additional Info --}}
            <section class="mt-9 grid gap-4 sm:grid-cols-2 print:mt-5 print:gap-3">
                <article class="break-inside-avoid rounded-2xl border border-black/[0.07] bg-white p-5 dark:border-white/10 dark:bg-white/[0.035] print:rounded-lg print:border-neutral-300 print:bg-white print:p-3">
                    <h2 class="text-xs font-bold uppercase tracking-[0.18em] text-[#698c2b] dark:text-accent print:text-neutral-800">Education &amp; Credentials</h2>
                    <h3 class="mt-3 text-sm font-semibold">Bachelor of Technology (B.Tech), Electronics Engineering</h3>
                    <p class="mt-1 text-xs text-muted dark:text-[#a1aaa3]">West Bengal University of Technology, Kolkata, India &middot; 2008–2012</p>
                    <ul class="mt-3 list-disc space-y-1 pl-5 text-sm leading-6 text-ink/80 dark:text-[#c5cdc6]">
                        <li>GATE M.Tech Qualified, 2013</li>
                        <li>Certificate of Excellence — IIT-BHU Techfest, &ldquo;ROBO-OPUS&rdquo;</li>
                    </ul>
                </article>

                <article class="break-inside-avoid rounded-2xl border border-black/[0.07] bg-white p-5 dark:border-white/10 dark:bg-white/[0.035] print:rounded-lg print:border-neutral-300 print:bg-white print:p-3">
                    <h2 class="text-xs font-bold uppercase tracking-[0.18em] text-[#698c2b] dark:text-accent print:text-neutral-800">Remote availability &amp; details</h2>
                    <ul class="mt-3 space-y-2 text-sm leading-6 text-ink/80 dark:text-[#c5cdc6]">
                        <li><strong>Languages:</strong> English, Hindi</li>
                        <li><strong>Work preference:</strong> Full-time / part-time remote employee, based in India, for an Australia-based employer.</li>
                        <li><strong>Verified metrics:</strong> 12+ years experience; team leadership/coordination of 5–10 people.</li>
                    </ul>
                </article>
            </section>

            @if ($cvAvailable)
                <div class="mt-8 flex flex-wrap items-center justify-between gap-3 rounded-2xl bg-[#eef1e9] px-5 py-4 print:hidden dark:bg-white/[0.05]">
                    <span class="text-xs text-muted dark:text-[#c5cdc6]">Prefer the original formatted PDF resume?</span>
                    <a class="inline-flex items-center gap-2 rounded-full bg-ink px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#2a3832] dark:bg-accent dark:text-ink dark:hover:bg-[#e1ff84]" href="{{ route('cv.download') }}">
                        Download PDF Resume
                    </a>
                </div>
            @endif
        </main>
    </div>
@endsection
