@extends('layouts.app')

@section('title', 'Événements')

@section('content')
    <h1>Événements</h1>

    @forelse ($evenements as $evenement)
        <article>
            <h2>
                <a href="{{ route('evenements.show', $evenement->idEvenement) }}">
                    {{ $evenement->titre }}
                </a>
            </h2>
            @if ($evenement->description)
                <p><strong>{{ $evenement->description }}</strong></p>
            @endif
            <p><strong>Lieu :</strong> {{ $evenement->lieu ?? '—' }}</p>
            <p><strong>Date de début :</strong> {{ $evenement->dateDebut->format('Y-m-d H:i') }}</p>
            @if ($evenement->dateFin)
                <p><strong>Date de fin :</strong> {{ $evenement->dateFin->format('Y-m-d H:i') }}</p>
            @endif
            <small>Statut : {{ $evenement->statut }}</small>
        </article>
    @empty
        <p>Aucun événement n'est disponible.</p>
    @endforelse
@endsection
