<?php

namespace Database\Factories;

use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->sentence(4);

        return [
            'title' => rtrim($title, '.'),
            'slug' => Str::slug($title),
            'category' => fake()->randomElement(['AI', 'Software Engineering', 'SaaS', 'Business Automation']),
            'excerpt' => fake()->sentence(16),
            'body' => "## Overview\n\n".fake()->paragraph(4)."\n\n- Key takeaway one\n- Key takeaway two",
            'tags' => ['Laravel', 'Architecture'],
            'reading_time_minutes' => fake()->numberBetween(3, 8),
            'published' => true,
            'published_at' => now(),
        ];
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes): array => [
            'published' => false,
            'published_at' => null,
        ]);
    }
}
