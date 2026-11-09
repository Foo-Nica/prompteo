@extends('layouts.app', ['title' => 'Résultats'])

@section('content')
    @if (! $full && $tier === \App\Enums\AccessTier::Free)
        <div class="box stack-sm">
            <strong class="title" style="font-size: 17px;">Ton essai de 3 jours est terminé</strong>
            <span class="lead" style="font-size: 14px;">Tu peux toujours chercher tes prompts. Pour les personnaliser automatiquement, abonne-toi.</span>
        </div>
    @elseif (! $full)
        <div class="box stack-sm">
            <strong class="title" style="font-size: 17px;">Tes actions du jour sont épuisées</strong>
            <span class="lead" style="font-size: 14px;">Voici une recherche simple. Tes actions reviennent demain, ou sans limite d'attente avec l'abonnement.</span>
        </div>
    @endif

    <div class="box stack-sm">
        <span class="label-caps">Ta demande</span>
        <span>{{ $log->query }}</span>
        <a href="{{ route('home') }}" style="font-size: 13px; font-weight: 700;">Modifier ma demande</a>
    </div>

    @if ($prompts->isEmpty())
        <div class="stack-sm">
            <h2>Aucun prompt trouvé</h2>
            <p class="lead">Essaie avec d'autres mots, par exemple « logo », « vidéo TikTok » ou « article SEO ».</p>
            <a class="btn btn-primary btn-block" href="{{ route('home') }}">Nouvelle recherche</a>
        </div>
    @else
        <p class="lead">
            {{ $prompts->count() }} prompt{{ $prompts->count() > 1 ? 's' : '' }} du Prompt Parfait
            {{ $prompts->count() > 1 ? 'correspondent' : 'correspond' }} à ton besoin.
            {{ $full ? 'Choisis celui qui te ressemble.' : 'Copie-les et remplace toi-même les crochets.' }}
        </p>

        @foreach ($prompts as $index => $prompt)
            @include('partials.prompt-card', [
                'prompt' => $prompt,
                'position' => $index + 1,
                'total' => $prompts->count(),
                'hidden' => $index >= $visible,
            ])
        @endforeach

        @if ($prompts->count() > $visible)
            @php $more = $prompts->count() - $visible; @endphp
            <button type="button" class="btn btn-block" style="border-style: dashed; background: transparent;" data-reveal=".extra-choice">Voir {{ $more }} autre{{ $more > 1 ? 's' : '' }} choix</button>
        @endif

        @unless ($full)
            <section class="notice stack" style="padding: 18px 16px;">
                <strong class="title" style="font-size: 19px;">Avec l'abonnement, tu débloques</strong>
                <ul style="margin: 0; padding-left: 20px; display: flex; flex-direction: column; gap: 8px;">
                    <li>3 à 5 prompts adaptés par recherche, au lieu de 2</li>
                    <li>Les crochets remplacés par tes informations</li>
                    <li>L'IA et la commande conseillées pour ton besoin</li>
                    <li>Les conseils pas à pas et les fichiers à joindre</li>
                    <li>{{ config('prompteo.subscription.actions_per_week') }} actions par semaine</li>
                </ul>
                <a class="btn btn-primary btn-block" href="{{ route('subscription.show') }}">S'abonner dès {{ number_format(config('prompteo.plans.mensuel.amount'), 0, ',', ' ') }} F CFA / mois</a>
            </section>
        @endunless
    @endif
@endsection
