@extends('layouts.app')

@section('title', 'Privacy Notice — '.config('portfolio.name'))
@section('description', 'How contact enquiry data and optional privacy-conscious analytics are handled on this portfolio website.')
@section('canonical', route('privacy'))

@section('content')
    <div class="min-h-screen">
        <header class="border-b border-black/[0.06] bg-paper/95 backdrop-blur dark:border-white/10 dark:bg-[#111513]/95">
            <div class="mx-auto flex max-w-3xl items-center justify-between px-5 py-4 sm:px-8">
                <a class="text-sm font-semibold text-ink hover:text-[#698c2b] dark:text-white dark:hover:text-accent" href="{{ route('home') }}">
                    &larr; Back to portfolio
                </a>
            </div>
        </header>

        <main class="mx-auto max-w-3xl px-5 py-12 sm:px-8 sm:py-16">
            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#698c2b] dark:text-accent">Privacy</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-[-0.04em]">Privacy Notice</h1>
            <p class="mt-4 text-sm leading-7 text-muted dark:text-[#b4bdb6]">
                This portfolio website collects only the minimum information needed to respond to recruitment and professional enquiries.
            </p>

            <div class="mt-8 space-y-8 text-sm leading-7 text-ink/80 dark:text-[#c5cdc6]">
                <section>
                    <h2 class="text-lg font-semibold text-ink dark:text-white">Contact enquiries</h2>
                    <p class="mt-2">
                        When you submit the contact form, the details you provide (name, work email, optional company, optional role/opportunity, message, and consent confirmation) are stored in this site's SQLite database so your enquiry can be reviewed and answered. If email notifications are configured, a copy is sent to the site owner's mailbox.
                    </p>
                    <p class="mt-2">
                        Please do not send passwords, passport numbers, identity documents, or other sensitive personal information through the contact form.
                    </p>
                </section>

                <section>
                    <h2 class="text-lg font-semibold text-ink dark:text-white">Analytics</h2>
                    @if (config('portfolio.analytics_script_url') && config('portfolio.analytics_domain'))
                        <p class="mt-2">
                            This site uses privacy-conscious analytics configured by the site owner to understand aggregate page views, CV downloads, and contact conversions without invasive session recording or cross-site tracking.
                        </p>
                    @else
                        <p class="mt-2">
                            No third-party analytics or advertising trackers are currently configured on this website.
                        </p>
                    @endif
                </section>

                <section>
                    <h2 class="text-lg font-semibold text-ink dark:text-white">Retention &amp; deletion</h2>
                    <p class="mt-2">
                        Contact enquiries are retained only as long as reasonably required to manage the conversation and should be deleted when no longer needed. To request deletion of a submitted enquiry, use the contact form or reach out via the published email address.
                    </p>
                </section>
            </div>
        </main>
    </div>
@endsection
