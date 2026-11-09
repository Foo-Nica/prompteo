<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(EbooksSeeder::class);

        if (app()->environment('local')) {
            User::factory()->create(['name' => 'Client essai', 'email' => 'essai@prompteo.test', 'trial_days_used' => 0]);
            User::factory()->trialExhausted()->create(['name' => 'Client gratuit', 'email' => 'gratuit@prompteo.test']);
            User::factory()->subscribed()->create(['name' => 'Client abonné', 'email' => 'abonne@prompteo.test']);
        }
    }
}
