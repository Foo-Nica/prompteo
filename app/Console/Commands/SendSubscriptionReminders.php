<?php

namespace App\Console\Commands;

use App\Models\SubscriptionReminder;
use App\Models\User;
use App\Notifications\SubscriptionEndingSoon;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('prompteo:rappels')]
#[Description('Prévient les abonnés 7 jours puis 3 jours avant la fin de leur formule')]
class SendSubscriptionReminders extends Command
{
    public function handle(): int
    {
        $sent = 0;

        $thresholds = collect(config('prompteo.subscription.reminder_days_before'))->sortDesc()->values();

        foreach ($thresholds as $index => $days) {
            $lower = $thresholds[$index + 1] ?? 0;

            $users = User::query()
                ->where('subscription_ends_at', '>', now()->addDays($lower))
                ->where('subscription_ends_at', '<=', now()->addDays($days))
                ->get();

            foreach ($users as $user) {
                $reminder = SubscriptionReminder::query()->firstOrCreate([
                    'user_id' => $user->id,
                    'subscription_ends_at' => $user->subscription_ends_at,
                    'days_before' => $days,
                ]);

                if (! $reminder->wasRecentlyCreated) {
                    continue;
                }

                $user->notify(new SubscriptionEndingSoon($days, $user->subscription_ends_at));
                $sent++;
            }
        }

        $this->info($sent.' rappel(s) envoyé(s).');

        return self::SUCCESS;
    }
}
