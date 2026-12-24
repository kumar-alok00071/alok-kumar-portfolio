<?php

namespace Database\Factories;

use App\Models\Experience;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Experience>
 */
class ExperienceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'organization' => fake()->company(),
            'role' => 'Full Stack Developer',
            'engagement_type' => 'Full-time',
            'start_date' => '2023-01-01',
            'end_date' => null,
            'is_current' => true,
            'summary' => fake()->sentence(14),
            'responsibilities' => [fake()->sentence(8), fake()->sentence(8)],
            'technologies' => ['PHP', 'Laravel', 'Vue 3'],
            'achievements' => [fake()->sentence(10)],
            'public_disclosure_approved' => true,
            'sort_order' => 0,
        ];
    }

    public function unapproved(): static
    {
        return $this->state(fn (array $attributes): array => [
            'public_disclosure_approved' => false,
        ]);
    }
}
