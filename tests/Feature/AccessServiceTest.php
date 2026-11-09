<?php

namespace Tests\Feature;

use App\Enums\AccessTier;
use App\Models\ActionLog;
use App\Models\User;
use App\Services\AccessService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccessServiceTest extends TestCase
{
    use RefreshDatabase;

    private AccessService $access;

    protected function setUp(): void
    {
        parent::setUp();
        $this->access = app(AccessService::class);
    }

    public function test_an_unused_account_keeps_its_three_trial_days(): void
    {
        $user = User::factory()->create();

        $this->travel(30)->days();

        $this->assertSame(AccessTier::Trial, $this->access->tier($user));
        $this->assertSame(0, $user->fresh()->trial_days_used);
    }

    public function test_only_days_with_activity_consume_the_trial(): void
    {
        $user = User::factory()->create();

        $this->access->recordAction($user, ActionLog::TYPE_SEARCH);
        $this->access->recordAction($user, ActionLog::TYPE_FILL);
        $this->assertSame(1, $user->fresh()->trial_days_used);

        $this->travel(5)->days();
        $this->access->recordAction($user->fresh(), ActionLog::TYPE_SEARCH);
        $this->travel(1)->days();
        $this->access->recordAction($user->fresh(), ActionLog::TYPE_SEARCH);
        $this->assertSame(3, $user->fresh()->trial_days_used);
        $this->assertSame(AccessTier::Trial, $this->access->tier($user->fresh()));

        $this->travel(1)->days();
        $this->assertSame(AccessTier::Free, $this->access->tier($user->fresh()));
    }

    public function test_trial_is_limited_to_twenty_actions_per_day(): void
    {
        $user = User::factory()->create();

        foreach (range(1, 20) as $i) {
            $this->assertTrue($this->access->canAct($user->fresh()));
            $this->access->recordAction($user->fresh(), ActionLog::TYPE_SEARCH);
        }

        $this->assertSame(0, $this->access->remainingActions($user->fresh()));
        $this->assertFalse($this->access->canAct($user->fresh()));
    }

    public function test_subscriber_has_three_hundred_actions_per_week(): void
    {
        $user = User::factory()->subscribed()->create(['subscription_started_at' => now()]);
        ActionLog::factory()->count(300)->create(['user_id' => $user->id, 'tier' => 'subscriber']);

        $this->assertFalse($this->access->canAct($user));

        $this->travel(7)->days();
        $this->assertSame(300, $this->access->remainingActions($user->fresh()));
    }

    public function test_free_clients_get_two_choices_and_full_clients_five(): void
    {
        $this->assertSame(2, $this->access->choicesFor(AccessTier::Free));
        $this->assertSame(5, $this->access->choicesFor(AccessTier::Trial));
        $this->assertSame(5, $this->access->choicesFor(AccessTier::Subscriber));
        $this->assertNull($this->access->remainingActions(User::factory()->trialExhausted()->create()));
    }

    public function test_paying_while_subscribed_extends_from_the_current_end(): void
    {
        $user = User::factory()->subscribed()->create();
        $end = $user->subscription_ends_at->copy();

        $newEnd = $this->access->extendSubscription($user, 90);

        $this->assertTrue($newEnd->equalTo($end->addDays(90)));
    }
}
