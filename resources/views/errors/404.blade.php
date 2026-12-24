@extends('layouts.app')

@section('title', 'Page Not Found — '.config('portfolio.name'))
@section('description', 'The page you are looking for could not be found.')

@section('content')
    <main class="grid min-h-screen place-items-center px-5 py-16 text-center">
        <div class="max-w-md">
            <p class="text-xs font-bold uppercase tracking-[0.22em] text-[#698c2b] dark:text-accent">404</p>
            <h1 class="mt-3 text-3xl font-semibold tracking-[-0.04em]">Page not found</h1>
            <p class="mt-3 text-sm leading-6 text-muted dark:text-[#a1aaa3]">
                The page you requested may have moved or is not currently published.
            </p>
            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <a class="rounded-full bg-ink px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#2a3832] dark:bg-accent dark:text-ink" href="{{ route('home') }}">
                    Back to portfolio
                </a>
                <a class="rounded-full border border-black/10 px-5 py-2.5 text-sm font-semibold text-ink hover:bg-black/5 dark:border-white/15 dark:text-white dark:hover:bg-white/10" href="{{ route('resume') }}">
                    View resume
                </a>
            </div>
        </div>
    </main>
@endsection
