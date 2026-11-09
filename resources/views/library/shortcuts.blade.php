@extends('layouts.app', ['title' => 'Commandes'])

@section('content')
    <div class="stack">
        <span class="pill">Tous les codes secrets de ChatGPT</span>
        <h1>Les commandes</h1>
        <div class="rule"></div>
        <p class="lead">Tape une commande dans ChatGPT pour obtenir un résultat sans écrire un long prompt.</p>
    </div>

    <form method="GET" action="{{ route('library.shortcuts') }}" class="stack-sm field" role="search">
        <label for="q">Chercher une commande</label>
        <input id="q" name="q" type="search" class="input" value="{{ $term }}" placeholder="Ex. photo, vidéo, facebook">
    </form>

    @forelse ($groups as $partie => $shortcuts)
        <section class="stack-sm">
            <h2 class="label-caps">{{ $partie }}</h2>
            <div class="list-table">
                @foreach ($shortcuts as $shortcut)
                    <div class="list-row">
                        <code>{{ $shortcut->commande }}</code>
                        <span style="font-size: 14px;">{{ $shortcut->description }}@if ($shortcut->plateforme !== 'ChatGPT') <span class="small">({{ $shortcut->plateforme }})</span>@endif</span>
                        <button type="button" class="copy-mini" data-copy="" data-text="{{ $shortcut->commande }}">Copier</button>
                    </div>
                @endforeach
            </div>
        </section>
    @empty
        <p class="lead">Aucune commande ne correspond à « {{ $term }} ».</p>
    @endforelse
@endsection
