<?php

namespace Database\Factories;

use App\Models\Skill;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Skill>
 */
class SkillFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->word(),
            'category' => fake()->randomElement(['Backend', 'Frontend', 'Database', 'AI', 'Architecture', 'Integrations', 'DevOps']),
            'description' => fake()->sentence(8),
            'project_slugs' => [],
            'sort_order' => 0,
        ];
    }
}
