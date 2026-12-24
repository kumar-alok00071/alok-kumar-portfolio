<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        Project::query()->updateOrCreate(
            ['slug' => 'personal-portfolio-platform'],
            [
                'title' => 'Personal Portfolio Platform',
                'category' => 'Web application',
                'summary' => 'A responsive developer portfolio with a Vue 3 interface, Laravel 13 backend, accessible light/dark themes, structured case studies, and SQLite-backed contact enquiries.',
                'problem' => 'Recruiters and engineering leaders reviewing remote candidates need immediate clarity on technical focus, location, remote-work availability, verified project contributions, and a low-friction way to get in touch.',
                'objectives' => [
                    'Clearly communicate India-based location and full-time remote availability for Australian teams.',
                    'Present evidence-backed project case studies without fabricated claims or agency clutter.',
                    'Provide an accessible, fast, responsive interface with reliable contact enquiry handling.',
                ],
                'responsibilities' => [
                    'Designed and implemented the Laravel 13 routes, controllers, models, migrations, and mail notifications.',
                    'Built the responsive Vue 3 + Tailwind CSS v4 frontend with keyboard accessibility and persisted theme switching.',
                    'Added server-side validation, rate limiting, honeypot spam protection, and PHPUnit feature test coverage.',
                ],
                'architecture' => 'Server-rendered Blade views hydrate a focused Vue 3 interactive shell for the homepage, backed by SQLite for published projects, skills, approved experience entries, and consented contact enquiries. Case studies, resume view, privacy notice, and XML sitemap are served as standard SEO-friendly Laravel routes.',
                'features' => [
                    'Persistent desktop sidebar and accessible mobile menu with Escape-key support.',
                    'Light/dark theme toggle honoring system preference and saved in localStorage.',
                    'Category-filtered project listing linking to dedicated structured case-study pages.',
                    'Validated contact form with honeypot field, throttling, SQLite persistence, and optional SMTP notification.',
                    'Print-friendly resume view, env-gated CV download route, and XML sitemap.',
                ],
                'decisions' => 'Used Laravel + Vue 3 + Tailwind CSS v4 + SQLite for a lean, self-contained single-repo deployment instead of a separate SPA backend. Deferred an admin panel and blog until verified content and regular publishing cadence are ready.',
                'outcome' => 'Live, test-covered portfolio foundation ready to receive verified project case studies, employment history, social links, and an ATS-friendly CV PDF.',
                'lessons_learned' => 'Keeping profile metadata in centralized config and gating unconfigured links/CV downloads prevents broken placeholders while allowing staged content rollout.',
                'confidentiality_notes' => 'Contains no client data or proprietary systems. All code is part of this public portfolio.',
                'role' => 'Design and full-stack implementation',
                'contribution_type' => 'personal',
                'status' => 'Built',
                'technologies' => ['Laravel', 'Vue 3', 'Tailwind CSS', 'SQLite', 'PHP', 'Vite'],
                'published' => true,
                'featured' => true,
                'sort_order' => 1,
            ],
        );
    }
}
