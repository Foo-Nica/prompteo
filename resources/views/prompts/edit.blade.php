@extends('layouts.app', ['title' => 'Personnaliser'])

@section('content')
    <div class="stack">
        <div class="choice-head">
            <span class="pill">Étape 2 sur 3 · Tes informations</span>
            @if ($position)
                <span class="choice-count">Choix {{ $position }} / {{ $total }}</span>
            @endif
        </div>
        <h1 style="font-size: 26px;">{{ $prompt->titre }}</h1>
        <div class="rule"></div>
        <p class="lead">
            @if (count($suggested))
                Prompteo a déjà rempli ce qu'il a compris de ta demande. Vérifie et complète.
            @else
                Remplis chaque champ : il remplacera le crochet correspondant dans le prompt.
            @endif
        </p>
    </div>

    @foreach ($attachments['required'] as $file)
        <div class="notice">
            <span class="label-caps">N'oublie pas de joindre</span>
            <span>{{ $file }} : tu la joindras dans l'IA avec le prompt.</span>
        </div>
    @endforeach
    @if (empty($attachments['required']) && count($attachments['advised']))
        <div class="notice">
            <span class="label-caps">Pense à joindre</span>
            <span>{{ implode(' · ', $attachments['advised']) }}</span>
        </div>
    @endif

    <form method="POST" action="{{ route('prompts.update', $prompt->code) }}" class="stack" style="gap: 20px;">
        @csrf
        @if ($search)
            <input type="hidden" name="recherche" value="{{ $search->id }}">
        @endif

        @forelse ($brackets as $index => $bracket)
            @php
                $id = 'champ-'.$index;
                $options = array_values(array_filter(array_map('trim', explode('/', $bracket)), fn ($o) => $o !== '' && mb_strlen($o) <= 40));
                $hasChips = count($options) >= 2 && count($options) <= 4 && mb_strlen($bracket) <= 80;
                $long = mb_strlen($bracket) > 40 || str_contains(mb_strtolower($bracket), 'description');
            @endphp
            <div class="stack-sm field">
                <label for="{{ $id }}">{{ \Illuminate\Support\Str::ucfirst(\Illuminate\Support\Str::limit($bracket, 70)) }}</label>
                <span class="hint">Remplace [{{ \Illuminate\Support\Str::limit($bracket, 70) }}]</span>
                @if ($long)
                    <textarea id="{{ $id }}" name="valeurs[{{ $bracket }}]" rows="3" class="input" maxlength="500">{{ $values[$bracket] ?? '' }}</textarea>
                @else
                    <input id="{{ $id }}" name="valeurs[{{ $bracket }}]" type="text" class="input" maxlength="500" value="{{ $values[$bracket] ?? '' }}">
                @endif
                @if (in_array($bracket, $suggested, true))
                    <span class="tag-ok">Rempli depuis ta demande</span>
                @endif
                @if ($hasChips)
                    <div class="chips">
                        @foreach ($options as $option)
                            <button type="button" class="chip" data-fill="{{ $id }}" data-value="{{ $option }}">{{ \Illuminate\Support\Str::ucfirst($option) }}</button>
                        @endforeach
                    </div>
                @endif
                @error('valeurs.'.$bracket) <p class="error">{{ $message }}</p> @enderror
            </div>
        @empty
            <p class="lead">Ce prompt n'a aucun crochet : il est prêt tel quel.</p>
        @endforelse

        <button type="submit" class="btn btn-primary btn-block">Générer mon prompt</button>
        <p class="small" style="text-align: center;">Compte pour 1 action · il t'en restera {{ max(0, $remaining - 1) }}</p>
    </form>

    @if ($search)
        <a class="btn" href="{{ route('search.show', $search) }}">Retour aux choix</a>
    @endif
@endsection
