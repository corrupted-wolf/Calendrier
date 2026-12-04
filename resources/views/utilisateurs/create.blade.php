@extends('layouts.app')

@section('title', 'Ajouter un utilisateur')

@section('content')
    {{-- Formulaire historique d'ajout, traité par UtilisateurController@store. --}}
    <h1>Ajouter un utilisateur</h1>

    @if ($errors->any())
        <div id="resume-erreurs" role="alert">
            <h2>Le formulaire contient des erreurs</h2>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('utilisateurs.store') }}" method="post">
        @csrf
        <label for="nomUtilisateur">Nom d'utilisateur</label>
        <input id="nomUtilisateur" name="nomUtilisateur" required maxlength="50"
               value="{{ old('nomUtilisateur') }}" @error('nomUtilisateur') aria-invalid="true" @enderror>
        @error('nomUtilisateur')<p>{{ $message }}</p>@enderror

        <label for="password">Mot de passe</label>
        <input id="password" name="password" type="password" required maxlength="255">
        @error('password')<p>{{ $message }}</p>@enderror

        <label for="prenom">Prénom</label>
        <input id="prenom" name="prenom" maxlength="50" value="{{ old('prenom') }}">

        <label for="nom">Nom</label>
        <input id="nom" name="nom" maxlength="50" value="{{ old('nom') }}">

        <label for="email">Email</label>
        <input id="email" name="email" type="email" maxlength="100" value="{{ old('email') }}">
        @error('email')<p>{{ $message }}</p>@enderror

        <label for="telephone">Téléphone</label>
        <input id="telephone" name="telephone" maxlength="20" value="{{ old('telephone') }}">

        <label for="role">Rôle</label>
        <select id="role" name="role" required>
            @foreach (['client' => 'Client', 'employe' => 'Employé', 'administrateur' => 'Administrateur'] as $value => $label)
                <option value="{{ $value }}" @selected(old('role', 'client') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('role')<p>{{ $message }}</p>@enderror

        <button type="submit">Ajouter</button>
        <a href="{{ route('evenements.index') }}">Annuler</a>
    </form>
@endsection
