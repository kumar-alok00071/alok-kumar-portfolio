<?php

namespace Database\Seeders;

use App\Models\Skill;
use Illuminate\Database\Seeder;

class SkillSeeder extends Seeder
{
    public function run(): void
    {
        $skills = [
            [
                'name' => 'PHP',
                'category' => 'Backend',
                'description' => 'Backend application logic, strict typing, and test coverage.',
                'project_slugs' => ['personal-portfolio-platform'],
                'sort_order' => 1,
            ],
            [
                'name' => 'Laravel',
                'category' => 'Backend',
                'description' => 'Routing, controllers, Eloquent models, validation, mail, and middleware.',
                'project_slugs' => ['personal-portfolio-platform'],
                'sort_order' => 2,
            ],
            [
                'name' => 'REST APIs',
                'category' => 'Backend',
                'description' => 'Structured JSON endpoints with validation and rate limiting.',
                'project_slugs' => ['personal-portfolio-platform'],
                'sort_order' => 3,
            ],
            [
                'name' => 'Vue 3',
                'category' => 'Frontend',
                'description' => 'Interactive single-file components with Composition API.',
                'project_slugs' => ['personal-portfolio-platform'],
                'sort_order' => 4,
            ],
            [
                'name' => 'JavaScript',
                'category' => 'Frontend',
                'description' => 'Client-side state, fetch workflows, and DOM accessibility.',
                'project_slugs' => ['personal-portfolio-platform'],
                'sort_order' => 5,
            ],
            [
                'name' => 'Tailwind CSS',
                'category' => 'Frontend',
                'description' => 'Responsive layouts, dark mode, and accessible design tokens.',
                'project_slugs' => ['personal-portfolio-platform'],
                'sort_order' => 6,
            ],
            [
                'name' => 'SQLite',
                'category' => 'Database',
                'description' => 'Schema migrations, Eloquent queries, and lightweight persistence.',
                'project_slugs' => ['personal-portfolio-platform'],
                'sort_order' => 7,
            ],
            [
                'name' => 'Vite',
                'category' => 'DevOps',
                'description' => 'Frontend asset bundling and production builds.',
                'project_slugs' => ['personal-portfolio-platform'],
                'sort_order' => 8,
            ],
            [
                'name' => 'Git',
                'category' => 'DevOps',
                'description' => 'Version control and structured repository workflow.',
                'project_slugs' => [],
                'sort_order' => 9,
            ],
        ];

        foreach ($skills as $skill) {
            Skill::query()->updateOrCreate(
                ['name' => $skill['name'], 'category' => $skill['category']],
                $skill,
            );
        }
    }
}
