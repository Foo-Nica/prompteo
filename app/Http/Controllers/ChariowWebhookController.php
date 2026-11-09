<?php

namespace App\Http\Controllers;

use App\Services\BuyerAccounts;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ChariowWebhookController extends Controller
{
    /**
     * Called by Chariow after a purchase of the pack. The exact payload must be
     * checked against the Chariow Pulse documentation; the email is looked up
     * in the usual places.
     */
    public function __invoke(Request $request, BuyerAccounts $accounts): Response
    {
        $secret = config('prompteo.chariow.webhook_secret');
        if (! $secret || ! hash_equals($secret, (string) ($request->header('X-Prompteo-Secret') ?? $request->query('secret')))) {
            return response('Non autorisé', 403);
        }

        $payload = $request->json()->all();
        $email = data_get($payload, 'customer.email')
            ?? data_get($payload, 'data.customer.email')
            ?? data_get($payload, 'sale.customer.email')
            ?? data_get($payload, 'email');

        if (! is_string($email) || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return response('Email introuvable', 422);
        }

        $accounts->createFromPurchase($email, data_get($payload, 'customer.name'));

        return response('ok');
    }
}
