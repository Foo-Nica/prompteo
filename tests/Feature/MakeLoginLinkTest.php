<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MakeLoginLinkTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_prints_a_signed_link_for_an_existing_account(): void
    {
        User::factory()->create(['email' => 'nicanor@example.com']);

        $this->artisan('prompteo:lien', ['email' => 'nicanor@example.com'])
            ->expectsOutputToContain('/connexion/')
            ->assertSuccessful();
    }

    public function test_it_refuses_unknown_emails_unless_asked_to_create(): void
    {
        $this->artisan('prompteo:lien', ['email' => 'nouveau@example.com'])->assertFailed();

        $this->artisan('prompteo:lien', ['email' => 'nouveau@example.com', '--creer' => true])->assertSuccessful();
        $this->assertDatabaseHas('users', ['email' => 'nouveau@example.com', 'trial_days_used' => 0]);
    }
}
