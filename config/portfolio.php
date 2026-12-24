<?php

return [
    'name' => env('PORTFOLIO_NAME', 'Alok Kumar'),
    'title' => env('PORTFOLIO_TITLE', 'Full Stack Developer · AI Application Developer'),
    'headline' => env('PORTFOLIO_HEADLINE', 'Thoughtful software. Built for people.'),
    'summary' => env(
        'PORTFOLIO_SUMMARY',
        'I build enterprise software, SaaS applications, and AI-powered business solutions. Based in India and open to full-time remote opportunities with Australian companies.',
    ),
    'location' => env('PORTFOLIO_LOCATION', 'India'),
    'availability' => env('PORTFOLIO_AVAILABILITY', 'Open to full-time remote roles with Australian companies.'),
    'remote_note' => env(
        'PORTFOLIO_REMOTE_NOTE',
        'Based in India and interested in full-time remote employment with Australian companies. Open to discussing suitable employment arrangements, Australian time-zone overlap, and onboarding requirements.',
    ),
    'contact_email' => env('PORTFOLIO_CONTACT_EMAIL'),
    'public_email' => env('PORTFOLIO_PUBLIC_EMAIL'),
    'linkedin_url' => env('PORTFOLIO_LINKEDIN_URL'),
    'github_url' => env('PORTFOLIO_GITHUB_URL'),
    'cv_path' => env('PORTFOLIO_CV_PATH', 'cv/alok-kumar-cv.pdf'),
    'cv_updated_at' => env('PORTFOLIO_CV_UPDATED_AT'),
    'analytics_script_url' => env('PORTFOLIO_ANALYTICS_SCRIPT_URL'),
    'analytics_domain' => env('PORTFOLIO_ANALYTICS_DOMAIN'),
];
