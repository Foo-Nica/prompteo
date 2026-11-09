@extends('layouts.app', ['title' => 'Abonnement'])

@section('content')
    <div class="stack">
        <span class="pill">Abonnement</span>
        <h1>Choisis ta formule</h1>
        <div class="rule"></div>
        <p class="lead">Toutes les fonctions, {{ config('prompteo.subscription.actions_per_week') }} actions par semaine. Pas de renouvellement automatique : on te prévient 7 jours puis 3 jours avant la fin.</p>
    </div>

    @if ($user->hasActiveSubscription())
        <div class="box">Ton abonnement est actif jusqu'au <strong>{{ $user->subscription_ends_at->translatedFormat('j F Y') }}</strong>. Un nouveau paiement s'ajoute à la suite.</div>
    @endif

    <form method="POST" action="{{ route('subscription.store') }}" class="stack">
        @csrf
        <fieldset style="margin: 0; padding: 0; border: 0;" class="stack">
            <legend class="label-caps" style="margin-bottom: 4px;">Formule</legend>
            @foreach ($plans as $key => $plan)
                @php $full = config('prompteo.plans.mensuel.amount') * intdiv($plan['days'], 30); @endphp
                <label class="plan">
                    <input type="radio" name="plan" value="{{ $key }}" {{ old('plan', 'trimestriel') === $key ? 'checked' : '' }}>
                    <span class="plan-name">
                        <strong>{{ $plan['label'] }}</strong>
                        @if ($full > $plan['amount'])
                            <span style="font-size: 13px; color: var(--gold-ink); font-weight: 700;">{{ number_format($plan['amount'], 0, ',', ' ') }} F au lieu de {{ number_format($full, 0, ',', ' ') }} F</span>
                        @else
                            <span class="small">{{ $plan['days'] }} jours d'accès complet</span>
                        @endif
                    </span>
                    <span class="plan-price">{{ number_format($plan['amount'], 0, ',', ' ') }} F</span>
                </label>
            @endforeach
            @error('plan') <p class="error">{{ $message }}</p> @enderror
        </fieldset>

        <button type="submit" class="btn btn-primary btn-block">Payer avec Mobile Money ou carte</button>
        <p class="small" style="text-align: center;">Paiement sécurisé par FedaPay. Le moyen de paiement (réseau Mobile Money ou carte) se choisit sur la page FedaPay selon ton pays.</p>
    </form>
@endsection
