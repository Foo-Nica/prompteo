<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Services\AccessService;
use App\Services\FedaPayGateway;
use App\Services\PaymentConfirmation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class SubscriptionController extends Controller
{
    public function show(Request $request, AccessService $access): View
    {
        return view('subscription.show', [
            'plans' => config('prompteo.plans'),
            'user' => $request->user(),
            'tier' => $access->tier($request->user()),
        ]);
    }

    public function store(Request $request, FedaPayGateway $gateway): RedirectResponse
    {
        $data = $request->validate(['plan' => ['required', Rule::in(array_keys(config('prompteo.plans')))]]);
        $plan = config('prompteo.plans.'.$data['plan']);

        $payment = $request->user()->payments()->create([
            'plan' => $data['plan'],
            'amount' => $plan['amount'],
            'status' => 'pending',
        ]);

        try {
            $url = $gateway->checkoutUrl($payment, $request->user(), route('subscription.return', $payment));
        } catch (Throwable $exception) {
            Log::error('Création du paiement FedaPay impossible', ['payment' => $payment->id, 'error' => $exception->getMessage()]);
            $payment->update(['status' => 'failed']);

            return back()->with('status', 'Le paiement n\'a pas pu démarrer. Réessaie dans un instant.');
        }

        return redirect()->away($url);
    }

    /**
     * Return page after FedaPay: the status is always re-checked with FedaPay,
     * never taken from the URL.
     */
    public function return(Request $request, Payment $payment, PaymentConfirmation $confirmation): RedirectResponse
    {
        abort_unless($payment->user_id === $request->user()->id, 404);

        try {
            $payment = $confirmation->verify($payment);
        } catch (Throwable $exception) {
            Log::error('Vérification FedaPay impossible', ['payment' => $payment->id, 'error' => $exception->getMessage()]);
        }

        return redirect()->route('home')->with('status', $payment->status === 'approved'
            ? 'Paiement reçu : ton abonnement est actif jusqu\'au '.$payment->period_ends_at->translatedFormat('j F Y').'.'
            : 'Ton paiement n\'est pas encore confirmé. Si tu as payé, il sera pris en compte dans quelques minutes.');
    }
}
