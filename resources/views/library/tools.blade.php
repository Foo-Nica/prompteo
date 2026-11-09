@extends('layouts.app', ['title' => 'IA secrètes'])

@section('content')
    <div class="stack">
        <span class="pill">IA secrètes</span>
        <h1>Les IA ultra-puissantes que 99 % des entrepreneurs ignorent</h1>
        <div class="rule"></div>
    </div>

    @foreach ($groups as $domaine => $tools)
        <section class="stack-sm">
            <h2 class="label-caps">{{ $domaine }}</h2>
            @foreach ($tools as $tool)
                <div class="tile" style="cursor: default;">
                    <strong>{{ $tool->nom }}</strong>
                    @if ($tool->accroche)<span style="color: var(--violet); font-weight: 600;">{{ \Illuminate\Support\Str::ucfirst($tool->accroche) }}</span>@endif
                    @if ($tool->description)<span style="color: var(--soft); font-size: 14px;">{{ $tool->description }}</span>@endif
                    @foreach ($tool->points as $point)
                        <span>· {{ $point }}</span>
                    @endforeach
                </div>
            @endforeach
        </section>
    @endforeach
@endsection
