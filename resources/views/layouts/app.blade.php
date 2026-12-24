<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#f7f8f5">
    <title>@yield('title', config('portfolio.name').' — Full Stack & AI Developer')</title>
    <meta name="description" content="@yield('description', config('portfolio.summary'))">
    <link rel="canonical" href="@yield('canonical', url()->current())">
    <meta property="og:title" content="@yield('og_title', config('portfolio.name').' — Full Stack & AI Developer')">
    <meta property="og:description" content="@yield('og_description', config('portfolio.summary'))">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:url" content="@yield('canonical', url()->current())">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="@yield('og_title', config('portfolio.name').' — Full Stack & AI Developer')">
    <meta name="twitter:description" content="@yield('og_description', config('portfolio.summary'))">
    @if (config('portfolio.analytics_script_url') && config('portfolio.analytics_domain'))
        <script defer data-domain="{{ config('portfolio.analytics_domain') }}" src="{{ config('portfolio.analytics_script_url') }}"></script>
    @endif
    <script>
        try {
            if (localStorage.getItem('portfolio-theme') === 'dark' ||
                (!localStorage.getItem('portfolio-theme') && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            }
        } catch (error) {
            // Theme preference is optional when browser storage is unavailable.
        }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="bg-paper text-ink antialiased dark:bg-[#111513] dark:text-[#edf1e9]">
    @yield('content')
</body>
</html>
