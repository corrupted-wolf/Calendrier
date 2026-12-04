<!DOCTYPE html>
{{-- Gabarit commun : navigation, langue, thème et notifications encadrent chaque page. --}}
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script>
        (() => {
            const theme = localStorage.getItem('theme');
            document.documentElement.dataset.theme = theme === 'dark' ? 'dark' : 'light';
        })();
    </script>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <title>@yield('title', __('ui.app.name'))</title>
</head>
<body>
    <a class="skip-link" href="#contenu">{{ __('ui.app.skip_to_content') }}</a>
    <header aria-label="{{ __('ui.app.navigation') }}">
        <nav class="primary-navigation" aria-label="{{ __('ui.app.navigation') }}">
            <a class="brand" href="{{ route('evenements.index') }}">{{ __('ui.app.name') }}</a>
            <div class="nav-links">
                <a href="{{ route('recits.index') }}">{{ __('ui.app.stories') }}</a>
                <a href="{{ route('react-calendar') }}">{{ __('ui.app.react_calendar') }}</a>
                @auth
                    <a href="{{ route('compte.compte') }}">{{ __('ui.app.my_account') }}</a>
                    @can('gerer-comptes')
                        <a href="{{ route('admin.comptes.index') }}">{{ __('ui.app.account_management') }}</a>
                    @endcan
                @else
                    <a href="{{ route('connexion') }}">{{ __('ui.app.login') }}</a>
                    <a href="{{ route('inscription') }}">{{ __('ui.app.register') }}</a>
                @endauth
            </div>
        </nav>
        <div class="header-tools">
            <form action="{{ route('locale.update') }}" method="post" class="language-form">
                @csrf
                <label for="locale">{{ __('ui.app.language') }}</label>
                <select id="locale" name="locale" onchange="this.form.submit()">
                    <option value="fr" @selected(app()->getLocale() === 'fr')>{{ __('ui.app.french') }}</option>
                    <option value="en" @selected(app()->getLocale() === 'en')>{{ __('ui.app.english') }}</option>
                </select>
                <button class="button-secondary" type="submit">{{ __('ui.app.change_language') }}</button>
            </form>
            <button id="theme-toggle" class="theme-toggle button-secondary" type="button"
                    aria-label="{{ __('ui.app.toggle_theme') }}"
                    title="{{ __('ui.app.toggle_theme') }}">
                <span class="theme-icon" aria-hidden="true">☾</span>
                <span class="theme-label">{{ __('ui.app.dark_theme') }}</span>
            </button>
            @auth
                <div class="account-actions">
                    <a class="nav-user" href="{{ route('compte.compte') }}">
                        <span class="account-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->nomAffiche(), 0, 1)) }}</span>
                        {{ auth()->user()->nomAffiche() }}
                    </a>
                    <form action="{{ route('deconnexion') }}" method="post">
                        @csrf
                        <button class="button-secondary" type="submit">{{ __('ui.app.logout') }}</button>
                    </form>
                </div>
            @endauth
        </div>
    </header>
    <main id="contenu" tabindex="-1">
        @if (session('status'))
            <p role="status" aria-label="{{ __('ui.app.status') }}">{{ session('status') }}</p>
        @endif
        @yield('content')
    </main>
    @stack('scripts')
    {{-- Le thème est conservé dans le navigateur, indépendamment de la session Laravel. --}}
    <script>
        const boutonTheme = document.getElementById('theme-toggle');
        const texteTheme = {
            light: @json(__('ui.app.dark_theme')),
            dark: @json(__('ui.app.light_theme')),
        };

        function afficherTheme(theme) {
            document.documentElement.dataset.theme = theme;
            boutonTheme.querySelector('.theme-label').textContent = texteTheme[theme];
            boutonTheme.querySelector('.theme-icon').textContent = theme === 'dark' ? '☀' : '☾';
            boutonTheme.setAttribute('aria-pressed', String(theme === 'dark'));
        }

        afficherTheme(document.documentElement.dataset.theme);
        boutonTheme.addEventListener('click', () => {
            const theme = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
            localStorage.setItem('theme', theme);
            afficherTheme(theme);
        });
    </script>
</body>
</html>
