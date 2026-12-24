<?php

namespace Database\Factories;

use App\Models\BuildUpdate;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BuildUpdate>
 */
class BuildUpdateFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(4),
            'stage' => fake()->randomElement(BuildUpdate::STAGES),
            'summary' => fake()->sentence(14),
            'details' => fake()->paragraph(),
            'published' => true,
            'published_at' => now(),
            'sort_order' => 0,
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
