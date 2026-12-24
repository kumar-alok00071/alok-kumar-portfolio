@extends('layouts.app')

@section('title', 'Products — '.config('portfolio.name'))
@section('description', 'Personal software products, SaaS tools, and experiments built by '.config('portfolio.name').'.')
@section('canonical', route('products.index'))

@section('content')
    <div class="min-h-screen">
        <header class="border-b border-black/[0.06] bg-paper/95 backdrop-blur dark:border-white/10 dark:bg-[#111513]/95">
            <div class="mx-auto flex max-w-4xl items-center justify-between gap-4 px-5 py-4 sm:px-8">
                <a class="text-sm font-semibold text-ink hover:text-[#698c2b] dark:text-white dark:hover:text-accent" href="{{ route('home') }}">
                    &larr; Portfolio
                </a>
                <nav aria-label="Section links" class="flex items-center gap-4 text-xs font-semibold text-muted dark:text-[#a1aaa3]">
                    <a class="hover:text-ink dark:hover:text-white" href="{{ route('blog.index') }}">Writing</a>
                    <a class="text-ink dark:text-white" href="{{ route('products.index') }}">Products</a>
                    <a class="hover:text-ink dark:hover:text-white" href="{{ route('building.index') }}">Building</a>
                </nav>
            </div>
        </header>

        <main class="mx-auto max-w-4xl px-5 py-12 sm:px-8 sm:py-16">
            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#698c2b] dark:text-accent">Products</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-[-0.04em] sm:text-4xl">Personal products &amp; tools</h1>
            <p class="mt-3 max-w-2xl text-sm leading-7 text-muted dark:text-[#b4bdb6]">
                Independent software products, SaaS experiments, and developer tools — kept distinct from client and employer work.
            </p>

            @if ($products->isNotEmpty())
                <div class="mt-8 grid gap-4 md:grid-cols-2">
                    @foreach ($products as $product)
                        <article class="flex flex-col rounded-2xl border border-black/[0.07] bg-white p-6 dark:border-white/10 dark:bg-white/[0.035]">
                            <div class="flex items-center justify-between gap-3">
                                <span class="rounded-full bg-[#eef1e9] px-2.5 py-1 text-[10px] font-semibold uppercase tracking-[0.12em] text-ink/75 dark:bg-white/10 dark:text-white/75">{{ $product->status }}</span>
                            </div>
                            <h2 class="mt-3 text-lg font-semibold tracking-tight">{{ $product->name }}</h2>
                            <p class="mt-1 text-xs font-medium text-[#698c2b] dark:text-accent">{{ $product->tagline }}</p>
                            <p class="mt-3 text-sm leading-6 text-muted dark:text-[#b4bdb6]">{{ $product->summary }}</p>
                            @if (! empty($product->technologies))
                                <div class="mt-4 flex flex-wrap gap-2">
                                    @foreach ($product->technologies as $tech)
                                        <span class="rounded-full border border-black/[0.07] px-2.5 py-1 text-[10px] text-muted dark:border-white/10 dark:text-[#b3bcb5]">{{ $tech }}</span>
                                    @endforeach
                                </div>
                            @endif
                            @if ($product->url || $product->repository_url)
                                <div class="mt-auto flex flex-wrap gap-4 border-t border-black/[0.06] pt-4 text-xs font-semibold dark:border-white/10" style="margin-top: 1.25rem;">
                                    @if ($product->url)
                                        <a class="underline decoration-[#9ab553] underline-offset-4 hover:text-[#698c2b] dark:hover:text-accent" href="{{ $product->url }}" target="_blank" rel="noopener noreferrer">Visit product</a>
                                    @endif
                                    @if ($product->repository_url)
                                        <a class="text-muted hover:text-ink dark:text-[#a1aaa3] dark:hover:text-white" href="{{ $product->repository_url }}" target="_blank" rel="noopener noreferrer">Source code</a>
                                    @endif
                                </div>
                            @endif
                        </article>
                    @endforeach
                </div>
            @else
                <div class="mt-8 rounded-2xl border border-dashed border-black/15 p-8 text-sm text-muted dark:border-white/15 dark:text-[#a1aaa3]">
                    No products are listed publicly yet. Add verified entries to the <code class="font-mono text-xs">products</code> table when ready.
                </div>
            @endif
        </main>
    </div>
@endsection
