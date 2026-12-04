@extends('layouts.app')

@section('title', 'Confirmer la suppression')

@section('content')
    {{-- Confirme la suppression via UtilisateurController@destroy. --}}
    <h1>Confirmer la suppression</h1>
    <p>
        Voulez-vous supprimer l'utilisateur
        <strong>{{ $utilisateur->nomUtilisateur }}</strong> ?
    </p>
    <ul>
        <li>Prénom : {{ $utilisateur->prenom ?? '' }}</li>
        <li>Nom : {{ $utilisateur->nom ?? '' }}</li>
        <li>Email : {{ $utilisateur->email ?? '' }}</li>
        <li>Téléphone : {{ $utilisateur->telephone ?? '' }}</li>
        <li>Rôle : {{ $utilisateur->role }}</li>
    </ul>
    <form action="{{ route('utilisateurs.destroy') }}" method="post">
        @csrf
        <input type="hidden" name="id" value="{{ $utilisateur->idUtilisateur }}">
        <button type="submit">Confirmer la suppression</button>
        <a href="{{ route('evenements.index') }}">Annuler</a>
    </form>
@endsection
