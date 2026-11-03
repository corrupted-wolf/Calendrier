@extends('layouts.app')

@section('title', $evenement->titre)

@section('content')
    <p><a href="{{ route('evenements.index') }}">Retour aux événements</a></p>

    <article>
        <h1>{{ $evenement->titre }}</h1>
        @if ($evenement->description)
            <p>{{ $evenement->description }}</p>
        @endif
        <ul>
            <li><strong>Lieu :</strong> {{ $evenement->lieu ?? '—' }}</li>
            <li><strong>Date de début :</strong> {{ $evenement->dateDebut->format('Y-m-d H:i') }}</li>
            <li><strong>Date de fin :</strong> {{ $evenement->dateFin?->format('Y-m-d H:i') ?? '—' }}</li>
            <li><strong>Statut :</strong> {{ $evenement->statut }}</li>
        </ul>
    </article>

    <section>
        <h2>Participants</h2>
        <p><a href="{{ route('utilisateurs.create') }}">Ajouter un utilisateur</a></p>
        @forelse ($evenement->participants as $participant)
            <article>
                <h3>
                    @if ($participant->utilisateur)
                        <a href="{{ route('utilisateurs.show', ['id' => $participant->utilisateur->idUtilisateur, 'evenement' => $evenement->idEvenement]) }}">
                            {{ $participant->utilisateur->nomUtilisateur }}
                        </a>
                    @else
                        {{ $participant->username }}
                    @endif
                </h3>
                @if ($participant->utilisateur)
                    <p>{{ trim(($participant->utilisateur->prenom ?? '').' '.($participant->utilisateur->nom ?? '')) }}</p>
                @endif
                @if ($participant->email)
                    <p>Email : {{ $participant->email }}</p>
                @endif
                @if ($participant->telephone)
                    <p>Téléphone : {{ $participant->telephone }}</p>
                @endif
                @if ($participant->utilisateur)
                    <p>
                        <a href="{{ route('utilisateurs.confirm-delete', $participant->utilisateur->idUtilisateur) }}">
                            Supprimer
                        </a>
                    </p>
                @endif
            </article>
        @empty
            <p>Aucun participant n'est lié à cet événement.</p>
        @endforelse
    </section>
@endsection
