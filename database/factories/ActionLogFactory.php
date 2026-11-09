<?php

namespace Database\Factories;

use App\Models\ActionLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ActionLog>
 */
class ActionLogFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'type' => ActionLog::TYPE_SEARCH,
            'tier' => 'trial',
            'query' => fake()->sentence(),
            'prompt_code' => null,
        ];
    }
}
