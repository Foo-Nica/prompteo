<?php

namespace Database\Factories;

use App\Models\SubscriptionReminder;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SubscriptionReminder>
 */
class SubscriptionReminderFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'subscription_ends_at' => now()->addDays(7),
            'days_before' => 7,
        ];
    }
}
