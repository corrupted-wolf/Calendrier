@extends('layouts.app')

@section('title', 'Utilisateur : '.$utilisateur->nomUtilisateur)

@section('content')
    <h1>{{ $utilisateur->nomUtilisateur }}</h1>
    <article>
        <p><strong>Prénom :</strong> {{ $utilisateur->prenom ?? '—' }}</p>
        <p><strong>Nom :</strong> {{ $utilisateur->nom ?? '—' }}</p>
        <p><strong>Email :</strong> {{ $utilisateur->email ?? '—' }}</p>
        <p><strong>Téléphone :</strong> {{ $utilisateur->telephone ?? '—' }}</p>
        <p><strong>Rôle :</strong> {{ $utilisateur->role ?? '—' }}</p>
    </article>

    @if ($idEvenement)
        <a href="{{ route('evenements.show', $idEvenement) }}">Retour à l'événement</a>
    @else
        <a href="{{ route('evenements.index') }}">Retour aux événements</a>
    @endif
@endsection
