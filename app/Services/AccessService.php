<?php

namespace App\Services;

use App\Enums\AccessTier;
use App\Models\ActionLog;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class AccessService
{
    /**
     * Current access tier of a client.
     *
     * A trial day is only consumed on the first action of that day, so an
     * account that was created and never used keeps its 3 days.
     */
    public function tier(User $user): AccessTier
    {
        if ($user->hasActiveSubscription()) {
            return AccessTier::Subscriber;
        }

        if ($user->trial_last_day?->isToday()) {
            return AccessTier::Trial;
        }

        if ($user->trial_days_used < config('prompteo.trial.days')) {
            return AccessTier::Trial;
        }

        return AccessTier::Free;
    }

    /**
     * Counted actions left in the current period, null when not limited.
     */
    public function remainingActions(User $user): ?int
    {
        return match ($this->tier($user)) {
            AccessTier::Trial => max(0, config('prompteo.trial.actions_per_day') - $this->countSince($user, now()->startOfDay(), AccessTier::Trial)),
            AccessTier::Subscriber => max(0, config('prompteo.subscription.actions_per_week') - $this->countSince($user, $this->currentWeekStart($user), AccessTier::Subscriber)),
            AccessTier::Free => null,
        };
    }

    /**
     * Whether the client may still run a full action (search or bracket filling).
     */
    public function canAct(User $user): bool
    {
        $remaining = $this->remainingActions($user);

        return $remaining === null || $remaining > 0;
    }

    /**
     * Number of prompts returned by a search.
     */
    public function choicesFor(AccessTier $tier): int
    {
        return $tier->hasFullAccess() ? config('prompteo.choices.full') : config('prompteo.choices.free');
    }

    /**
     * Log an action. Searches of free clients (and searches made once the daily
     * trial limit is reached) are logged with the free tier and never counted.
     *
     * @param  array<string, mixed>  $attributes  extra columns (results, values)
     */
    public function recordAction(User $user, string $type, ?string $query = null, ?string $promptCode = null, array $attributes = [], bool $counted = true): ActionLog
    {
        return DB::transaction(function () use ($user, $type, $query, $promptCode, $attributes, $counted): ActionLog {
            $tier = $counted ? $this->tier($user) : AccessTier::Free;

            if ($tier === AccessTier::Trial && ! $user->trial_last_day?->isToday()) {
                $user->forceFill([
                    'trial_days_used' => $user->trial_days_used + 1,
                    'trial_last_day' => now()->toDateString(),
                ])->save();
            }

            return $user->actionLogs()->create([
                'type' => $type,
                'tier' => $tier->value,
                'query' => $query,
                'prompt_code' => $promptCode,
                ...$attributes,
            ]);
        });
    }

    /**
     * Trial days already consumed, today included.
     */
    public function trialDayNumber(User $user): int
    {
        return max(1, (int) $user->trial_days_used);
    }

    /**
     * Start of the current 7-day window, anchored on the subscription start.
     */
    public function currentWeekStart(User $user): Carbon
    {
        $start = ($user->subscription_started_at ?? now())->copy();
        $weeks = intdiv((int) $start->diffInDays(now()), 7);

        return $start->addDays($weeks * 7);
    }

    /**
     * Extend (or start) a subscription after a confirmed payment.
     */
    public function extendSubscription(User $user, int $days): Carbon
    {
        if ($user->hasActiveSubscription()) {
            $ends = $user->subscription_ends_at->copy()->addDays($days);
        } else {
            $user->subscription_started_at = now();
            $ends = now()->addDays($days);
        }

        $user->subscription_ends_at = $ends;
        $user->save();

        return $ends;
    }

    private function countSince(User $user, Carbon $since, AccessTier $tier): int
    {
        return $user->actionLogs()
            ->where('tier', $tier->value)
            ->where('created_at', '>=', $since)
            ->count();
    }
}
