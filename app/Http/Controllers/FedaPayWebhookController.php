<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Services\FedaPayGateway;
use App\Services\PaymentConfirmation;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class FedaPayWebhookController extends Controller
{
    /**
     * FedaPay notifies us; we verify the signature, then ask FedaPay for the
     * real status before granting anything.
     */
    public function __invoke(Request $request, FedaPayGateway $gateway, PaymentConfirmation $confirmation): Response
    {
        if (! $gateway->hasValidSignature($request->getContent(), $request->header('X-FEDAPAY-SIGNATURE'))) {
            return response('Signature invalide', 403);
        }

        $transactionId = (string) data_get($request->json()->all(), 'entity.id', '');
        $payment = Payment::query()->where('provider_reference', $transactionId)->first();

        if ($payment) {
            $confirmation->verify($payment);
        }

        return response('ok');
    }
}
