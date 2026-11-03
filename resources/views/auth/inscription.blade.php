@extends('layouts.app')

@section('title', 'Créer un compte')

@section('content')
    <h1>Créer un compte</h1>
    <form action="{{ route('inscription.store') }}" method="post">
        @csrf
        <label for="nom">Nom</label>
        <input id="nom" name="nom" maxlength="50" value="{{ old('nom') }}"
               autocomplete="name" required>
        @error('nom')<p role="alert">{{ $message }}</p>@enderror

        <label for="identifiant">Identifiant</label>
        <input id="identifiant" name="identifiant" maxlength="50"
               value="{{ old('identifiant') }}" autocomplete="username" required>
        @error('identifiant')<p role="alert">{{ $message }}</p>@enderror

        <label for="mot_de_passe">Mot de passe</label>
        <input id="mot_de_passe" name="mot_de_passe" type="password" maxlength="255"
               autocomplete="new-password" required>
        @error('mot_de_passe')<p role="alert">{{ $message }}</p>@enderror

        <label for="mot_de_passe_confirmation">Confirmer le mot de passe</label>
        <input id="mot_de_passe_confirmation" name="mot_de_passe_confirmation"
               type="password" maxlength="255" autocomplete="new-password" required>

        <button type="submit">Créer mon compte</button>
    </form>
    <p>Vous avez déjà un compte ? <a href="{{ route('connexion') }}">Se connecter</a>.</p>
@endsection
