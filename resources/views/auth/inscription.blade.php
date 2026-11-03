@extends('layouts.app')

@section('title', __('ui.auth.register_title'))

@section('content')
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

        <label for="mot_de_passe">{{ __('ui.auth.password') }}</label>
        <input id="mot_de_passe" name="mot_de_passe" type="password" maxlength="255"
               autocomplete="new-password" required>
        @error('mot_de_passe')<p role="alert">{{ $message }}</p>@enderror

        <label for="mot_de_passe_confirmation">{{ __('ui.auth.password_confirmation') }}</label>
        <input id="mot_de_passe_confirmation" name="mot_de_passe_confirmation"
               type="password" maxlength="255" autocomplete="new-password" required>

        <button type="submit">{{ __('ui.auth.register_button') }}</button>
    </form>
    <p>{{ __('ui.auth.already_registered') }} <a href="{{ route('connexion') }}">{{ __('ui.auth.sign_in') }}</a>.</p>
@endsection
