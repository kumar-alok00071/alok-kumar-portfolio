<?php

namespace Database\Seeders;

use App\Models\Skill;
use Illuminate\Database\Seeder;

class SkillSeeder extends Seeder
{
    public function run(): void
    {
        Skill::query()->delete();

        $skills = [
            // Backend — Advanced
            ['name' => 'PHP', 'category' => 'Backend — Advanced', 'description' => 'Core backend engineering, strict typing, and enterprise architectures.', 'project_slugs' => ['personal-portfolio-platform'], 'sort_order' => 1],
            ['name' => 'Laravel', 'category' => 'Backend — Advanced', 'description' => 'Eloquent ORM, REST APIs, Sanctum, queues, validation, and testing.', 'project_slugs' => ['personal-portfolio-platform'], 'sort_order' => 2],
            ['name' => 'CodeIgniter', 'category' => 'Backend — Advanced', 'description' => 'Maintenance and modernization of legacy PHP web applications.', 'project_slugs' => [], 'sort_order' => 3],
            ['name' => 'RESTful APIs', 'category' => 'Backend — Advanced', 'description' => 'Structured JSON APIs with authentication, rate limiting, and integrations.', 'project_slugs' => ['personal-portfolio-platform'], 'sort_order' => 4],

            // Frontend — Intermediate
            ['name' => 'React.js', 'category' => 'Frontend — Intermediate', 'description' => 'Component-driven interfaces and API integration.', 'project_slugs' => [], 'sort_order' => 5],
            ['name' => 'Next.js', 'category' => 'Frontend — Intermediate', 'description' => 'App Router web applications, SSR, and SaaS dashboards.', 'project_slugs' => [], 'sort_order' => 6],
            ['name' => 'Vue.js', 'category' => 'Frontend — Intermediate', 'description' => 'Vue 3 Composition API, Inertia.js, and interactive UIs.', 'project_slugs' => ['personal-portfolio-platform'], 'sort_order' => 7],
            ['name' => 'JavaScript', 'category' => 'Frontend — Intermediate', 'description' => 'Client-side state, fetch workflows, and DOM accessibility.', 'project_slugs' => ['personal-portfolio-platform'], 'sort_order' => 8],
            ['name' => 'jQuery, HTML5, CSS3, Bootstrap & Tailwind', 'category' => 'Frontend — Intermediate', 'description' => 'Responsive layouts, dark mode, and cross-browser UI delivery.', 'project_slugs' => ['personal-portfolio-platform'], 'sort_order' => 9],

            // AI Application Integration
            ['name' => 'OpenAI API Integration', 'category' => 'AI Application Integration', 'description' => 'API-connected AI features and automated business workflows.', 'project_slugs' => [], 'sort_order' => 10],
            ['name' => 'Prompt Engineering', 'category' => 'AI Application Integration', 'description' => 'Structured prompting for consistent domain workflows.', 'project_slugs' => [], 'sort_order' => 11],
            ['name' => 'Chatbot & Workflow Concepts', 'category' => 'AI Application Integration', 'description' => 'Conversational workflows and AI-assisted follow-up initiatives.', 'project_slugs' => [], 'sort_order' => 12],

            // SaaS & Enterprise
            ['name' => 'CRM & ERP Systems', 'category' => 'SaaS & Enterprise', 'description' => 'Sales/purchase, inventory, approvals, invoicing, and reporting.', 'project_slugs' => [], 'sort_order' => 13],
            ['name' => 'LMS & Real-Estate Platforms', 'category' => 'SaaS & Enterprise', 'description' => 'Property portals, lead pipelines, and education management.', 'project_slugs' => [], 'sort_order' => 14],
            ['name' => 'eCommerce & Inventory Workflows', 'category' => 'SaaS & Enterprise', 'description' => 'Multi-module commerce and operational business automation.', 'project_slugs' => [], 'sort_order' => 15],

            // Database / Cloud / DevOps
            ['name' => 'MySQL & SQLite', 'category' => 'Database / Cloud / DevOps', 'description' => 'Relational modeling, migrations, indexing, and performance.', 'project_slugs' => ['personal-portfolio-platform'], 'sort_order' => 16],
            ['name' => 'AWS & DigitalOcean', 'category' => 'Database / Cloud / DevOps', 'description' => 'Cloud hosting, storage/email integrations, and deployments.', 'project_slugs' => [], 'sort_order' => 17],
            ['name' => 'Docker, Git, GitLab & cPanel/WHM', 'category' => 'Database / Cloud / DevOps', 'description' => 'Version control, containers, and server operations.', 'project_slugs' => ['personal-portfolio-platform'], 'sort_order' => 18],

            // Mobile / CMS
            ['name' => 'React Native, Flutter & Android', 'category' => 'Mobile / CMS', 'description' => 'Mobile application development integrated with REST backends.', 'project_slugs' => [], 'sort_order' => 19],
            ['name' => 'WordPress, OpenCart, Shopify & Magento', 'category' => 'Mobile / CMS', 'description' => 'CMS customization, storefronts, and eCommerce delivery.', 'project_slugs' => [], 'sort_order' => 20],
        ];

        foreach ($skills as $skill) {
            Skill::query()->updateOrCreate(
                ['name' => $skill['name'], 'category' => $skill['category']],
                $skill,
            );
        }
    }
}
