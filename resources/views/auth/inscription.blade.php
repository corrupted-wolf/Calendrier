@extends('layouts.app')

@section('title', __('ui.auth.register_title'))

@section('content')
    {{-- Envoie les nouvelles coordonnées à AuthentificationController@inscrire. --}}
    <h1>{{ __('ui.auth.register_title') }}</h1>
    <form action="{{ route('inscription.store') }}" method="post">
        @csrf
        <label for="nom">{{ __('ui.auth.name') }}</label>
        <input id="nom" name="nom" maxlength="50" value="{{ old('nom') }}"
               autocomplete="name" required>
        @error('nom')<p role="alert">{{ $message }}</p>@enderror

        <label for="identifiant">{{ __('ui.auth.identifier') }}</label>
        <input id="identifiant" name="identifiant" maxlength="50"
               value="{{ old('identifiant') }}" autocomplete="username" required>
        @error('identifiant')<p role="alert">{{ $message }}</p>@enderror

        <label for="courriel">{{ __('ui.auth.email') }}</label>
        <input id="courriel" name="courriel" type="email" maxlength="255"
               value="{{ old('courriel') }}" autocomplete="email" required>
        @error('courriel')<p role="alert">{{ $message }}</p>@enderror

        <label for="mot_de_passe">{{ __('ui.auth.password') }}</label>
        <input id="mot_de_passe" name="mot_de_passe" type="password" maxlength="255"
               autocomplete="new-password" required>
        @error('mot_de_passe')<p role="alert">{{ $message }}</p>@enderror

        <label for="mot_de_passe_confirmation">{{ __('ui.auth.password_confirmation') }}</label>
        <input id="mot_de_passe_confirmation" name="mot_de_passe_confirmation"
               type="password" maxlength="255" autocomplete="new-password" required>

        {{-- Le site key vient de la configuration de service reCAPTCHA. --}}
        <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
        @error('g-recaptcha-response') <p>{{ $message }}</p> @enderror


        <button type="submit">{{ __('ui.auth.register_button') }}</button>
    </form>
    <p>{{ __('ui.auth.already_registered') }} <a href="{{ route('connexion') }}">{{ __('ui.auth.sign_in') }}</a>.</p>
@endsection
@push('scripts')
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
@endpush
