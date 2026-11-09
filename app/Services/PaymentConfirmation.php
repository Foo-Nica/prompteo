<?php

namespace App\Services;

use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class PaymentConfirmation
{
    public function __construct(private FedaPayGateway $gateway, private AccessService $access) {}

    /**
     * Ask FedaPay for the real status and, when approved, extend the subscription.
     * Safe to call several times (return page and webhook): a payment counts once.
     */
    public function verify(Payment $payment): Payment
    {
        if ($payment->status === 'approved' || ! $payment->provider_reference) {
            return $payment;
        }

        $status = $this->gateway->status($payment->provider_reference);

        if ($status !== 'approved') {
            $payment->update(['status' => $status ?: 'pending']);

            return $payment;
        }

        return $this->approve($payment);
    }

    public function approve(Payment $payment): Payment
    {
        return DB::transaction(function () use ($payment): Payment {
            $payment = Payment::query()->lockForUpdate()->findOrFail($payment->id);
            if ($payment->status === 'approved') {
                return $payment;
            }

            $days = config('prompteo.plans.'.$payment->plan.'.days');
            $ends = $this->access->extendSubscription($payment->user, $days);

            $payment->update(['status' => 'approved', 'paid_at' => now(), 'period_ends_at' => $ends]);

            return $payment;
        });
    }
}
