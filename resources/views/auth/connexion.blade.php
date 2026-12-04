@extends('layouts.app')

@section('title', __('ui.auth.login_title'))

@section('content')
    {{-- Envoie les identifiants à AuthentificationController@connecter. --}}
    <h1>{{ __('ui.auth.login_title') }}</h1>
    <form action="{{ route('authentifier') }}" method="post">
        @csrf
        <label for="identifiant">{{ __('ui.auth.identifier') }}</label>
        <input id="identifiant" name="identifiant" value="{{ old('identifiant') }}"
               autocomplete="username" required autofocus>
        @error('identifiant')<p role="alert">{{ $message }}</p>@enderror

        <label for="mot_de_passe">{{ __('ui.auth.password') }}</label>
        <input id="mot_de_passe" name="mot_de_passe" type="password"
               autocomplete="current-password" required>
        @error('mot_de_passe')<p role="alert">{{ $message }}</p>@enderror

        <button type="submit">{{ __('ui.auth.login_button') }}</button>
    </form>
    <p>{{ __('ui.auth.not_registered') }} <a href="{{ route('inscription') }}">{{ __('ui.auth.sign_up') }}</a>.</p>
@endsection
