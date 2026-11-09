<?php

namespace Database\Factories;

use App\Models\Payment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'plan' => 'mensuel',
            'amount' => 2500,
            'status' => 'pending',
            'provider' => 'fedapay',
            'provider_reference' => (string) fake()->unique()->numberBetween(100000, 999999),
            'paid_at' => null,
            'period_ends_at' => null,
        ];
    }
}
