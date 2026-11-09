<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#1C1E21">
    <title>{{ isset($title) ? $title.' - Prompteo' : 'Prompteo' }}</title>
    <link rel="manifest" href="/manifest.webmanifest">
    <link rel="icon" href="/icons/icon-192.png">
    <link rel="apple-touch-icon" href="/icons/icon-192.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;700&family=DM+Sans:wght@400;500;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
    <script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}" defer></script>
</head>
<body>
    @auth
        @inject('access', 'App\Services\AccessService')
        @php
            $currentTier = $access->tier(auth()->user());
            $left = $access->remainingActions(auth()->user());
        @endphp
        <header class="topbar">
            <a class="brand" href="{{ route('home') }}">Prompt<span>eo</span></a>
            @if ($currentTier === \App\Enums\AccessTier::Free)
                <a class="status-chip is-muted" href="{{ route('subscription.show') }}">Recherche simple</a>
            @elseif ($currentTier === \App\Enums\AccessTier::Trial && request()->routeIs('home'))
                <span class="status-chip">Essai · jour {{ $access->trialDayNumber(auth()->user()) }} sur {{ config('prompteo.trial.days') }}</span>
            @else
                <span class="status-chip">{{ $left }} action{{ $left > 1 ? 's' : '' }} restante{{ $left > 1 ? 's' : '' }}</span>
            @endif
        </header>
    @else
        <header class="topbar">
            <span class="brand">Prompt<span>eo</span></span>
        </header>
    @endauth

    <main class="page">
        @if (session('status'))
            <div class="flash" role="status">{{ session('status') }}</div>
        @endif

        @yield('content')
    </main>

    @auth
        <footer class="footer">
            <a href="{{ route('library.shortcuts') }}">Commandes</a> ·
            <a href="{{ route('library.tools') }}">IA secrètes</a> ·
            <a href="{{ route('subscription.show') }}">Abonnement</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Me déconnecter</button>
            </form>
            <p>Collection Entrepreneur Moderne · Nicanor KSH Solutions</p>
        </footer>
    @endauth
</body>
</html>
