@extends('layouts.app')

@section('title', 'Connexion')

@section('content')
    <h1>Connexion</h1>
    <form action="{{ route('authentifier') }}" method="post">
        @csrf
        <label for="identifiant">Identifiant</label>
        <input id="identifiant" name="identifiant" value="{{ old('identifiant') }}"
               autocomplete="username" required autofocus>
        @error('identifiant')<p role="alert">{{ $message }}</p>@enderror

        <label for="mot_de_passe">Mot de passe</label>
        <input id="mot_de_passe" name="mot_de_passe" type="password"
               autocomplete="current-password" required>
        @error('mot_de_passe')<p role="alert">{{ $message }}</p>@enderror

        <button type="submit">Se connecter</button>
    </form>
    <p>Pas encore de compte ? <a href="{{ route('inscription') }}">Inscrivez-vous</a>.</p>
@endsection
