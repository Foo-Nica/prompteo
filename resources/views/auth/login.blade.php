@extends('layouts.app', ['title' => 'Connexion'])

@section('content')
    <div class="stack">
        <span class="pill">Le Prompt Parfait · accès client</span>
        <h1>Connexion</h1>
        <div class="rule"></div>
        <p class="lead">Indique l'email utilisé pour acheter le pack. Tu recevras un lien pour te connecter, sans mot de passe.</p>
    </div>

    <form method="POST" action="{{ route('login.send') }}" class="stack">
        @csrf
        <div class="stack-sm field">
            <label for="email">Ton email</label>
            <input id="email" name="email" type="email" class="input is-accent" value="{{ old('email') }}" required autocomplete="email" inputmode="email">
            @error('email') <p class="error">{{ $message }}</p> @enderror
        </div>
        <button type="submit" class="btn btn-primary btn-block">Recevoir mon lien de connexion</button>
    </form>

    <p class="small">Pas encore client ? Le pack et l'accès à Prompteo sont disponibles sur la boutique NKS.</p>
@endsection
