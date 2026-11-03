@extends('layouts.app')

@section('title', $evenement->titre)

@section('content')
    <p><a href="{{ route('evenements.index') }}">{{ __('ui.events.back') }}</a></p>

    <article>
        <h1>{{ $evenement->titre }}</h1>
        @can('gerer-evenements')
            <p><a href="{{ route('evenements.edit', $evenement->idEvenement) }}">{{ __('ui.events.edit') }}</a></p>
        @endcan
        @if ($evenement->description)
            <p>{{ $evenement->description }}</p>
        @endif
        <ul>
            <li><strong>{{ __('ui.events.location') }} :</strong> {{ $evenement->lieu ?? __('ui.common.no_value') }}</li>
            <li><strong>{{ __('ui.events.start_date') }} :</strong> {{ $evenement->dateDebut->format('Y-m-d H:i') }}</li>
            <li><strong>{{ __('ui.events.end_date') }} :</strong> {{ $evenement->dateFin?->format('Y-m-d H:i') ?? __('ui.common.no_value') }}</li>
            <li><strong>{{ __('ui.events.status') }} :</strong> {{ $evenement->statut }}</li>
        </ul>
        @if ($evenement->planFichier)
            <section aria-labelledby="resume-evenement">
                <h2 id="resume-evenement">{{ __('ui.events.plan_title') }}</h2>
                <p>{{ __('ui.events.plan_available') }}</p>
                <a href="{{ route('evenements.plan.download', $evenement->idEvenement) }}">
                    {{ __('ui.events.download_plan') }}
                </a>
            </section>
        @endif
    </article>

    <section>
        <h2>{{ __('ui.participants.title') }}</h2>
        @can('gerer-comptes')
            <p><a href="{{ route('evenements.participants', $evenement->idEvenement) }}">{{ __('ui.participants.add') }}</a></p>
        @endcan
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
                    <p>{{ __('ui.accounts.email') }} : {{ $participant->email }}</p>
                @endif
                @if ($participant->telephone)
                    <p>{{ __('ui.accounts.phone') }} : {{ $participant->telephone }}</p>
                @endif
                @if ($participant->utilisateur)
                    @can('gerer-comptes')
                        <form action="{{ route('evenements.participants.destroy', [$evenement->idEvenement, $participant->utilisateur->idUtilisateur]) }}" method="post">
                            @csrf
                            @method('DELETE')
                            <button type="submit">{{ __('ui.participants.remove') }}</button>
                        </form>
                    @endcan
                @endif
            </article>
        @empty
            <p>{{ __('ui.participants.none_for_event') }}</p>
        @endforelse
    </section>
@endsection
