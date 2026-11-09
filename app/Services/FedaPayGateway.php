<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Minimal FedaPay client (REST API). Endpoints and payload shapes follow the
 * public FedaPay API and must be checked against its documentation and the
 * sandbox before going live.
 */
class FedaPayGateway
{
    /**
     * Create the transaction and return the FedaPay payment page URL.
     */
    public function checkoutUrl(Payment $payment, User $user, string $callbackUrl): string
    {
        $transaction = $this->client()->post('/transactions', [
            'description' => 'Prompteo - abonnement '.$payment->plan,
            'amount' => $payment->amount,
            'currency' => ['iso' => config('prompteo.currency')],
            'callback_url' => $callbackUrl,
            'customer' => ['email' => $user->email],
        ])->throw()->json('v1/transaction');

        if (! isset($transaction['id'])) {
            throw new RuntimeException('Réponse FedaPay inattendue à la création de la transaction.');
        }

        $payment->update(['provider_reference' => (string) $transaction['id']]);

        $token = $this->client()->post('/transactions/'.$transaction['id'].'/token')->throw()->json();

        if (empty($token['url'])) {
            throw new RuntimeException('Réponse FedaPay inattendue à la création du lien de paiement.');
        }

        return $token['url'];
    }

    /**
     * Status of a transaction as FedaPay reports it ("approved", "pending", "declined"...).
     */
    public function status(string $transactionId): string
    {
        return (string) $this->client()->get('/transactions/'.$transactionId)->throw()->json('v1/transaction.status');
    }

    /**
     * Check the signature header sent with a webhook ("t=timestamp,s=signature").
     */
    public function hasValidSignature(string $payload, ?string $header): bool
    {
        $secret = config('prompteo.fedapay.webhook_secret');
        if (! $secret || ! $header) {
            return false;
        }

        parse_str(str_replace(',', '&', $header), $parts);
        if (empty($parts['t']) || empty($parts['s'])) {
            return false;
        }

        return hash_equals(hash_hmac('sha256', $parts['t'].'.'.$payload, $secret), (string) $parts['s']);
    }

    private function client(): PendingRequest
    {
        $secret = config('prompteo.fedapay.secret_key');
        if (! $secret) {
            throw new RuntimeException('FEDAPAY_SECRET_KEY manquante dans le fichier .env.');
        }

        $base = config('prompteo.fedapay.environment') === 'live'
            ? 'https://api.fedapay.com/v1'
            : 'https://sandbox-api.fedapay.com/v1';

        return Http::baseUrl($base)->withToken($secret)->acceptJson()->timeout(20);
    }
}
