@extends('layouts.app', ['title' => 'Prompt prêt'])

@section('content')
    <div class="stack">
        <span class="pill">Étape 3 sur 3 · Prêt à copier</span>
        <h1 style="font-size: 26px;">Ton prompt personnalisé</h1>
        <div class="rule"></div>
    </div>

    <div class="stack">
        <div class="prompt-box"><pre>{!! $html !!}</pre></div>
        <button type="button" class="btn btn-primary btn-block" data-copy="" data-text="{{ $filled }}">Copier le prompt</button>
    </div>

    @if (count($attachments['required']) || count($attachments['advised']))
        <section class="notice">
            <span class="label-caps">À joindre avec le prompt</span>
            <span>{{ implode(' · ', array_merge($attachments['required'], $attachments['advised'])) }}</span>
        </section>
    @endif

    <section class="stack-sm" aria-labelledby="ia">
        <h2 class="label-caps" id="ia">IA conseillée</h2>
        <div class="tile" style="--tile: var(--violet); cursor: default;">
            <strong style="font-size: 18px;">{{ $tool['nom'] }}</strong>
            <span style="font-size: 14px; color: var(--soft);">{{ $tool['why'] }}</span>
            @if ($prompt->outils)
                <span>Outils cités dans le livre pour ce prompt : {{ $prompt->outils }}</span>
            @endif
            <span>Source : {{ $tool['source'] }}</span>
        </div>
    </section>

    @if ($shortcuts->isNotEmpty())
        @php $line = $shortcuts->pluck('commande')->implode(' '); @endphp
        <section class="stack-sm" aria-labelledby="commande">
            <h2 class="label-caps" id="commande">Commande rapide</h2>
            <div class="box-dark stack-sm">
                <div class="shortcut-line">
                    <span class="mono-lg">{{ $line }}</span>
                    <button type="button" class="copy-mini" data-copy="" data-text="{{ $line }}">Copier</button>
                </div>
                @foreach ($shortcuts as $shortcut)
                    <span style="font-size: 14px; color: var(--soft);"><span class="bracket">{{ $shortcut->commande }}</span> : {{ $shortcut->description }}</span>
                @endforeach
                <span class="small">Dans ChatGPT, tu peux taper ces commandes au lieu du long prompt.</span>
            </div>
        </section>
    @endif

    <section class="stack-sm" aria-labelledby="conseils">
        <h2 class="label-caps" id="conseils">Conseils pas à pas</h2>
        <ol class="steps">
            @foreach ($advice as $step)
                <li>{{ $step }}</li>
            @endforeach
        </ol>
    </section>

    <a class="btn btn-block" href="{{ route('home') }}">Nouvelle recherche</a>
@endsection
