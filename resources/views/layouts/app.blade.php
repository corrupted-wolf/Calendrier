<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <title>@yield('title', __('ui.app.name'))</title>
</head>
<body>
    <header aria-label="{{ __('ui.app.navigation') }}">
        <nav>
            <a href="{{ route('evenements.index') }}">{{ __('ui.app.name') }}</a>
            <a href="{{ route('recits.index') }}">{{ __('ui.app.stories') }}</a>
        @auth
            <a href="{{ route('compte.compte') }}">{{ __('Mon compte') }}</a>
            <span>{{ auth()->user()->nomAffiche() }}</span>
            @can('gerer-comptes')
                <a href="{{ route('admin.comptes.index') }}">{{ __('ui.app.account_management') }}</a>
            @endcan
            <form action="{{ route('deconnexion') }}" method="post">
                @csrf
                <button type="submit">{{ __('ui.app.logout') }}</button>
            </form>
        @else
            <a href="{{ route('connexion') }}">{{ __('ui.app.login') }}</a>
            <a href="{{ route('inscription') }}">{{ __('ui.app.register') }}</a>
        @endauth
        </nav>
        <form action="{{ route('locale.update') }}" method="post" class="language-form">
            @csrf
            <label for="locale">{{ __('ui.app.language') }}</label>
            <select id="locale" name="locale" onchange="this.form.submit()">
                <option value="fr" @selected(app()->getLocale() === 'fr')>{{ __('ui.app.french') }}</option>
                <option value="en" @selected(app()->getLocale() === 'en')>{{ __('ui.app.english') }}</option>
            </select>
            <button type="submit">{{ __('ui.app.change_language') }}</button>
        </form>
    </header>
    <main>
        @if (session('status'))
            <p role="status" aria-label="{{ __('ui.app.status') }}">{{ session('status') }}</p>
        @endif
        @yield('content')
    </main>
    @stack('scripts')
</body>
</html>
