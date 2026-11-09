<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * A buyer whose 3 trial days are all used and who has no subscription.
     */
    public function trialExhausted(): static
    {
        return $this->state(fn (array $attributes) => [
            'trial_days_used' => 3,
            'trial_last_day' => now()->subDay()->toDateString(),
        ]);
    }

    /**
     * A buyer with an active subscription.
     */
    public function subscribed(): static
    {
        return $this->state(fn (array $attributes) => [
            'trial_days_used' => 3,
            'trial_last_day' => now()->subDays(10)->toDateString(),
            'subscription_started_at' => now()->subDays(3),
            'subscription_ends_at' => now()->addDays(27),
        ]);
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
