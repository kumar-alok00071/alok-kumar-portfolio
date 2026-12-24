<?php

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->words(3, true);

        return [
            'title' => Str::title($title),
            'slug' => Str::slug($title),
            'category' => fake()->randomElement(['Web application', 'SaaS', 'Enterprise Software', 'AI & Automation', 'APIs & Integrations']),
            'summary' => fake()->sentence(16),
            'problem' => fake()->paragraph(),
            'objectives' => [fake()->sentence(8), fake()->sentence(8)],
            'responsibilities' => [fake()->sentence(8), fake()->sentence(8)],
            'architecture' => fake()->paragraph(),
            'features' => [fake()->sentence(6), fake()->sentence(6)],
            'decisions' => fake()->paragraph(),
            'outcome' => fake()->sentence(12),
            'lessons_learned' => fake()->sentence(12),
            'confidentiality_notes' => null,
            'role' => 'Full-stack developer',
            'contribution_type' => 'personal',
            'status' => 'Built',
            'technologies' => ['Laravel', 'Vue 3', 'Tailwind CSS', 'SQLite'],
            'demo_url' => null,
            'repository_url' => null,
            'image_path' => null,
            'screenshots' => [],
            'published' => true,
            'featured' => false,
            'sort_order' => 0,
        ];
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes): array => [
            'published' => false,
            'status' => 'Draft',
        ]);
    }
}
