{{-- One "Choix" card, same layout as the prompt slides of the guide --}}
<article class="choice {{ $hidden ? 'is-hidden extra-choice' : '' }}">
    <div class="choice-head">
        <span class="pill">{{ $prompt->badge() }}</span>
        <span class="choice-count">Choix {{ $position }} / {{ $total }}</span>
    </div>
    <h2>{{ $prompt->titre }}</h2>
    <div class="rule"></div>
    <div class="prompt-box"><pre id="prompt-{{ $prompt->code }}">{!! $filler->highlightBrackets($prompt->texte) !!}</pre></div>
    @php $count = count($prompt->crochets); @endphp
    <p class="small">
        {{ $count }} crochet{{ $count > 1 ? 's' : '' }} à remplir
        @if ($prompt->outils) · Outils : {{ $prompt->outils }} @endif
    </p>
    <div class="btn-row">
        @if ($full)
            <a class="btn btn-primary" href="{{ route('prompts.edit', ['prompt' => $prompt->code, 'recherche' => $log->id]) }}">Personnaliser</a>
            <button type="button" class="btn" data-copy="prompt-{{ $prompt->code }}">Copier tel quel</button>
        @else
            <button type="button" class="btn" data-copy="prompt-{{ $prompt->code }}">Copier le prompt</button>
        @endif
    </div>
</article>
