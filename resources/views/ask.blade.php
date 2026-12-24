@extends('layouts.app')

@section('title', 'Ask Portfolio Knowledge Base — '.config('portfolio.name'))
@section('description', 'Ask questions answered strictly from published projects, skills, articles, and verified profile details.')
@section('canonical', route('ask.index'))

@section('content')
    <div class="min-h-screen">
        <header class="border-b border-black/[0.06] bg-paper/95 backdrop-blur dark:border-white/10 dark:bg-[#111513]/95">
            <div class="mx-auto flex max-w-3xl items-center justify-between px-5 py-4 sm:px-8">
                <a class="text-sm font-semibold text-ink hover:text-[#698c2b] dark:text-white dark:hover:text-accent" href="{{ route('home') }}">
                    &larr; Portfolio
                </a>
                <nav aria-label="Section links" class="flex items-center gap-4 text-xs font-semibold text-muted dark:text-[#a1aaa3]">
                    <a class="hover:text-ink dark:hover:text-white" href="{{ route('blog.index') }}">Writing</a>
                    <a class="hover:text-ink dark:hover:text-white" href="{{ route('products.index') }}">Products</a>
                    <a class="hover:text-ink dark:hover:text-white" href="{{ route('building.index') }}">Building</a>
                </nav>
            </div>
        </header>

        <main class="mx-auto max-w-3xl px-5 py-12 sm:px-8 sm:py-16">
            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#698c2b] dark:text-accent">Knowledge base</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-[-0.04em] sm:text-4xl">Ask the portfolio</h1>
            <p class="mt-3 text-sm leading-7 text-muted dark:text-[#b4bdb6]">
                Answers are grounded strictly in published projects, skills, articles, approved experience, and profile details. Nothing is invented or pulled from drafts.
            </p>

            <form id="ask-form" class="mt-8 rounded-2xl border border-black/[0.07] bg-white p-5 dark:border-white/10 dark:bg-white/[0.035]" data-endpoint="{{ route('ask.query') }}">
                <label class="block text-xs font-medium text-ink/80 dark:text-[#d0d7d1]" for="question">Your question</label>
                <div class="mt-2 flex flex-col gap-3 sm:flex-row">
                    <input
                        id="question"
                        name="question"
                        type="text"
                        required
                        minlength="2"
                        maxlength="400"
                        placeholder="e.g. Is Alok open to remote work with Australian companies?"
                        class="flex-1 rounded-xl border border-black/10 bg-[#fcfcfa] px-4 py-3 text-sm outline-none transition placeholder:text-muted/70 focus:border-[#91b83d] focus:ring-2 focus:ring-[#91b83d]/15 dark:border-white/10 dark:bg-[#141916] dark:text-white dark:placeholder:text-[#78817a]"
                    >
                    <button
                        id="ask-submit"
                        type="submit"
                        class="rounded-xl bg-ink px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#2a3832] disabled:opacity-60 dark:bg-accent dark:text-ink"
                    >
                        Ask
                    </button>
                </div>
            </form>

            <div id="ask-result" class="mt-6 hidden space-y-4">
                <div class="rounded-2xl border border-black/[0.07] bg-white p-6 dark:border-white/10 dark:bg-white/[0.035]">
                    <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#698c2b] dark:text-accent">Answer</p>
                    <p id="ask-answer" class="mt-2 text-sm leading-7 text-ink/85 dark:text-[#d0d7d1]"></p>
                </div>
                <div id="ask-sources" class="grid gap-3"></div>
            </div>
        </main>
    </div>

    <script>
        const form = document.getElementById('ask-form');
        const input = document.getElementById('question');
        const button = document.getElementById('ask-submit');
        const result = document.getElementById('ask-result');
        const answerEl = document.getElementById('ask-answer');
        const sourcesEl = document.getElementById('ask-sources');

        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            button.disabled = true;
            button.textContent = 'Searching...';
            sourcesEl.innerHTML = '';

            try {
                const response = await fetch(form.dataset.endpoint, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({ question: input.value }),
                });

                const payload = await response.json();
                result.classList.remove('hidden');

                if (!response.ok) {
                    answerEl.textContent = payload.message || 'Could not process your question. Please try again.';
                    return;
                }

                answerEl.textContent = payload.answer;

                (payload.sources || []).forEach((source) => {
                    const card = document.createElement('a');
                    card.href = source.url;
                    card.className = 'block rounded-xl border border-black/[0.07] bg-white p-4 transition hover:shadow-sm dark:border-white/10 dark:bg-white/[0.035]';

                    const badge = document.createElement('span');
                    badge.className = 'text-[10px] font-bold uppercase tracking-[0.14em] text-[#698c2b] dark:text-accent';
                    badge.textContent = source.type;

                    const title = document.createElement('p');
                    title.className = 'mt-1 text-sm font-semibold text-ink dark:text-white';
                    title.textContent = source.title;

                    const snippet = document.createElement('p');
                    snippet.className = 'mt-1 text-xs leading-5 text-muted dark:text-[#a1aaa3]';
                    snippet.textContent = source.snippet;

                    card.append(badge, title, snippet);
                    sourcesEl.append(card);
                });
            } catch (error) {
                result.classList.remove('hidden');
                answerEl.textContent = 'Could not reach the server. Please try again.';
            } finally {
                button.disabled = false;
                button.textContent = 'Ask';
            }
        });
    </script>
@endsection
