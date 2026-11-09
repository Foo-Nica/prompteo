<?php

namespace App\Models;

use Database\Factories\SubscriptionReminderFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['user_id', 'subscription_ends_at', 'days_before'])]
class SubscriptionReminder extends Model
{
    /** @use HasFactory<SubscriptionReminderFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['subscription_ends_at' => 'datetime'];
    }
}
