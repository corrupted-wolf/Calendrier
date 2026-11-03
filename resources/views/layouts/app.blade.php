<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title>@yield('title', config('app.name', 'Calendrier'))</title>
</head>
<body>
    <header>
        <a href="{{ route('evenements.index') }}">Calendrier</a>
        <a href="{{ route('recits.index') }}">Récits</a>
        @auth
            <span>{{ auth()->user()->nomAffiche() }}</span>
            <form action="{{ route('deconnexion') }}" method="post">
                @csrf
                <button type="submit">Se déconnecter</button>
            </form>
        @else
            <a href="{{ route('connexion') }}">Connexion</a>
            <a href="{{ route('inscription') }}">Créer un compte</a>
        @endauth
    </header>
    <main>
        @if (session('status'))
            <p role="status">{{ session('status') }}</p>
        @endif
        @yield('content')
    </main>
</body>
</html>
