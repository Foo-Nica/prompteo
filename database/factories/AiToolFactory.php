<?php

namespace Database\Factories;

use App\Models\AiTool;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AiTool>
 */
class AiToolFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => 'IA-'.fake()->unique()->numerify('###'),
            'nom' => ucfirst(fake()->unique()->word()),
            'accroche' => fake()->sentence(4),
            'description' => fake()->sentence(),
            'points' => [],
            'domaine' => 'Images',
        ];
    }
}
