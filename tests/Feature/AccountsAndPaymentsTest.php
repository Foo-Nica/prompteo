<?php

namespace Tests\Feature;

use App\Models\Payment;
use App\Models\User;
use App\Notifications\MagicLoginLink;
use App\Notifications\SubscriptionEndingSoon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class AccountsAndPaymentsTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_buyer_receives_a_login_link_and_unknown_emails_get_the_same_answer(): void
    {
        Notification::fake();
        $user = User::factory()->create(['email' => 'client@example.com']);

        $this->post(route('login.send'), ['email' => 'Client@Example.com'])->assertSessionHas('status');
        $this->post(route('login.send'), ['email' => 'inconnu@example.com'])->assertSessionHas('status');

        Notification::assertSentTo($user, MagicLoginLink::class);
        Notification::assertCount(1);
    }

    public function test_the_signed_link_logs_the_client_in(): void
    {
        $user = User::factory()->create();

        $this->get(URL::temporarySignedRoute('login.magic', now()->addMinutes(30), ['user' => $user->id]))
            ->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);

        auth()->logout();
        $this->get(route('login.magic', ['user' => $user->id]))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_the_chariow_webhook_creates_the_account_once(): void
    {
        Notification::fake();
        config(['prompteo.chariow.webhook_secret' => 'secret-test']);

        $this->postJson(route('webhooks.chariow'), ['customer' => ['email' => 'acheteur@example.com']])->assertForbidden();

        $headers = ['X-Prompteo-Secret' => 'secret-test'];
        $this->postJson(route('webhooks.chariow'), ['customer' => ['email' => 'acheteur@example.com']], $headers)->assertOk();
        $this->postJson(route('webhooks.chariow'), ['customer' => ['email' => 'acheteur@example.com']], $headers)->assertOk();

        $this->assertSame(1, User::query()->where('email', 'acheteur@example.com')->count());
        Notification::assertCount(1);
    }

    public function test_buyers_can_be_imported_from_a_chariow_csv(): void
    {
        Notification::fake();
        User::factory()->create(['email' => 'deja@example.com']);
        $csv = tempnam(sys_get_temp_dir(), 'csv');
        file_put_contents($csv, "nom;email\nAwa;awa@example.com\nDéjà;deja@example.com\nX;pas-un-email\n");

        $this->artisan('prompteo:importer-acheteurs', ['fichier' => $csv])
            ->expectsOutputToContain('1 compte(s) créé(s), 2 ligne(s) ignorée(s)')
            ->assertSuccessful();

        $this->assertDatabaseHas('users', ['email' => 'awa@example.com', 'trial_days_used' => 0]);
    }

    public function test_a_payment_is_only_granted_after_fedapay_confirms_it(): void
    {
        config(['prompteo.fedapay.secret_key' => 'sk_test']);
        $user = User::factory()->trialExhausted()->create();

        Http::fake([
            '*/transactions' => Http::response(['v1/transaction' => ['id' => 4242]]),
            '*/transactions/4242/token' => Http::response(['token' => 't', 'url' => 'https://checkout.example/pay']),
            '*/transactions/4242' => Http::sequence()
                ->push(['v1/transaction' => ['status' => 'pending']])
                ->push(['v1/transaction' => ['status' => 'approved']]),
        ]);

        $this->actingAs($user)->post(route('subscription.store'), ['plan' => 'trimestriel'])
            ->assertRedirect('https://checkout.example/pay');
        $payment = Payment::query()->sole();
        $this->assertSame(6500, $payment->amount);

        $this->actingAs($user)->get(route('subscription.return', $payment));
        $this->assertFalse($user->fresh()->hasActiveSubscription());

        $this->actingAs($user)->get(route('subscription.return', $payment));
        $this->actingAs($user)->get(route('subscription.return', $payment));
        $this->assertTrue($user->fresh()->hasActiveSubscription());
        $this->assertSame(90, (int) round(now()->diffInDays($user->fresh()->subscription_ends_at)));
    }

    public function test_reminders_go_out_seven_then_three_days_before_the_end(): void
    {
        Notification::fake();
        $user = User::factory()->subscribed()->create(['subscription_ends_at' => now()->addDays(10)]);

        $this->artisan('prompteo:rappels')->assertSuccessful();
        Notification::assertNothingSent();

        $this->travel(4)->days();
        $this->artisan('prompteo:rappels');
        $this->artisan('prompteo:rappels');
        Notification::assertSentToTimes($user, SubscriptionEndingSoon::class, 1);

        $this->travel(4)->days();
        $this->artisan('prompteo:rappels');
        Notification::assertSentToTimes($user, SubscriptionEndingSoon::class, 2);
    }
}
