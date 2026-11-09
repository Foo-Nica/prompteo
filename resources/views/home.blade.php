@extends('layouts.app', ['title' => 'Accueil'])

@section('content')
    <div class="stack">
        <span class="pill">Le Prompt Parfait · {{ \App\Models\Prompt::count() }} prompts</span>
        <h1>Que veux-tu faire avec l'IA ?</h1>
        <div class="rule"></div>
        <p class="lead">Décris ton besoin en une phrase. Prompteo cherche les prompts qui y répondent{{ $tier->hasFullAccess() ? ' et les remplit avec tes informations' : '' }}.</p>
    </div>

    <form method="POST" action="{{ route('search.store') }}" class="stack-sm" id="search-form">
        @csrf
        <div class="stack-sm field">
            <label for="besoin">Ton besoin</label>
            <textarea id="besoin" name="besoin" rows="4" class="input is-accent" required minlength="3" maxlength="500" placeholder="Ex. Shooting photo corporate pour mon profil LinkedIn, je veux garder mon visage et mes lunettes.">{{ old('besoin') }}</textarea>
            @error('besoin') <p class="error">{{ $message }}</p> @enderror
        </div>
        <button type="submit" class="btn btn-primary btn-block">Trouver mes prompts</button>
        @if ($tier === \App\Enums\AccessTier::Trial)
            <p class="small">{{ $remaining }} action{{ $remaining > 1 ? 's' : '' }} restante{{ $remaining > 1 ? 's' : '' }} aujourd'hui sur {{ config('prompteo.trial.actions_per_day') }}</p>
        @elseif ($tier === \App\Enums\AccessTier::Subscriber)
            <p class="small">{{ $remaining }} action{{ $remaining > 1 ? 's' : '' }} restante{{ $remaining > 1 ? 's' : '' }} cette semaine</p>
        @else
            <p class="small">Recherche simple : 2 prompts par recherche. <a href="{{ route('subscription.show') }}">Débloquer la personnalisation</a></p>
        @endif
    </form>

    <section class="stack-sm" aria-labelledby="essaie">
        <h2 class="label-caps" id="essaie">Essaie avec</h2>
        <div class="chips">
            @foreach (['Shooting photo pro', 'Logo de marque', 'Pub Facebook', 'Vidéo produit', 'Site web', 'Article de blog'] as $example)
                <button type="button" class="chip" data-fill="besoin" data-value="{{ $example }}">{{ $example }}</button>
            @endforeach
        </div>
    </section>

    <section class="stack-sm" aria-labelledby="domaines">
        <h2 class="label-caps" id="domaines">Parcourir par domaine</h2>
        <div class="grid-2">
            @foreach ($domains as $domain)
                <form method="POST" action="{{ route('search.store') }}">
                    @csrf
                    <input type="hidden" name="besoin" value="{{ $domain['query'] }}">
                    <button type="submit" class="tile" style="--tile: {{ $domain['color'] }}; width: 100%;">
                        <strong>{{ $domain['label'] }}</strong>
                        <span>{{ $domain['count'] }} prompts</span>
                    </button>
                </form>
            @endforeach
        </div>
        <div class="grid-2">
            <a class="tile is-dark" href="{{ route('library.shortcuts') }}"><span class="mono">/commandes</span><span>{{ \App\Models\Shortcut::count() }} codes secrets</span></a>
            <a class="tile is-dark" href="{{ route('library.tools') }}"><strong style="color: var(--yellow);">IA secrètes</strong><span>{{ \App\Models\AiTool::count() }} outils puissants</span></a>
        </div>
    </section>
@endsection
