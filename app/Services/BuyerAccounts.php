<?php

namespace App\Services;

use App\Models\User;
use App\Notifications\MagicLoginLink;
use Illuminate\Support\Facades\URL;

class BuyerAccounts
{
    /**
     * Create (or keep) the account of a pack buyer and send the welcome link.
     * An existing account is never reset: its trial days stay as they are.
     */
    public function createFromPurchase(string $email, ?string $name = null, bool $notify = true): User
    {
        $user = User::query()->firstOrCreate(
            ['email' => mb_strtolower(trim($email))],
            ['name' => $name, 'source' => 'chariow'],
        );

        if ($notify && $user->wasRecentlyCreated) {
            $url = URL::temporarySignedRoute('login.magic', now()->addDays(7), ['user' => $user->id]);
            $user->notify(new MagicLoginLink($url));
        }

        return $user;
    }
}
