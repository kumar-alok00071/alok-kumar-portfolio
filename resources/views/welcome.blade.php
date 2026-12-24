@extends('layouts.app')

@section('title', config('portfolio.name').' | Full Stack & AI Developer | Remote Software Developer')
@section('description', config('portfolio.summary'))
@section('canonical', route('home'))
@section('og_title', config('portfolio.name').' — Full Stack & AI Developer')
@section('og_description', config('portfolio.summary'))

@push('head')
@php
    $sameAs = array_values(array_filter([
        config('portfolio.linkedin_url'),
        config('portfolio.github_url'),
    ]));

    $schema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'WebSite',
                'name' => config('portfolio.name').' — Developer Portfolio',
                'url' => route('home'),
            ],
            [
                '@type' => 'ProfilePage',
                'url' => route('home'),
                'mainEntity' => array_filter([
                    '@type' => 'Person',
                    'name' => config('portfolio.name'),
                    'jobTitle' => config('portfolio.title'),
                    'description' => config('portfolio.summary'),
                    'url' => route('home'),
                    'address' => [
                        '@type' => 'PostalAddress',
                        'addressCountry' => 'IN',
                    ],
                    'sameAs' => $sameAs ?: null,
                ]),
            ],
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
    <div
        id="portfolio-app"
        data-contact-url="{{ route('contact.store') }}"
        data-resume-url="{{ route('resume') }}"
        data-cv-download-url="{{ route('cv.download') }}"
        data-privacy-url="{{ route('privacy') }}"
        data-profile='@json($profile)'
        data-projects='@json($projects)'
        data-experiences='@json($experiences)'
        data-skill-groups='@json($skillGroups)'
        data-status="{{ session('status', '') }}"
    ></div>
@endsection
