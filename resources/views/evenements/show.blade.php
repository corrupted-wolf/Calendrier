@extends('layouts.app')

@section('title', $evenement->titre)

@section('content')
    {{-- EvenementController@show fournit l'événement et ses participants associés. --}}
    <p class="breadcrumb"><a href="{{ route('evenements.index') }}">{{ __('ui.events.back') }}</a></p>

    <article>
        <h1>{{ $evenement->titre }}</h1>
        @can('gerer-evenements')
            <div class="action-row">
                <a class="button button-secondary" href="{{ route('evenements.edit', $evenement->idEvenement) }}">
                    {{ __('ui.events.edit') }}
                </a>
                <a class="button button-danger-outline" href="{{ route('evenements.confirm-delete', $evenement->idEvenement) }}">
                    {{ __('ui.events.delete') }}
                </a>
            </div>
        @endcan
        @if ($evenement->description)
            <p>{{ $evenement->description }}</p>
        @endif
        <ul>
            <li><strong>{{ __('ui.events.location') }} :</strong> {{ $evenement->lieu ?? __('ui.common.no_value') }}</li>
            <li><strong>{{ __('ui.events.start_date') }} :</strong> {{ $evenement->dateDebut->locale(app()->getLocale())->translatedFormat('D j M Y, H:i') }}</li>
            <li><strong>{{ __('ui.events.end_date') }} :</strong> {{ $evenement->dateFin?->locale(app()->getLocale())->translatedFormat('D j M Y, H:i') ?? __('ui.common.no_value') }}</li>
            <li>
                <strong>{{ __('ui.events.status') }} :</strong>
                <span class="badge status-{{ $evenement->statut }}">
                    {{ $evenement->statutTraduit() }}
                </span>
            </li>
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
        {{-- Les coordonnées et actions de gestion sont réservées au personnel autorisé. --}}
        @can('gerer-evenements')
            <p><a class="button button-secondary" href="{{ route('evenements.participants', $evenement->idEvenement) }}">{{ __('ui.participants.add') }}</a></p>
        @endcan
        @forelse ($evenement->participants as $participant)
            <article class="participant-card">
                <h3>
                    @if ($participant->utilisateur)
                        <a href="{{ route('utilisateurs.show', ['id' => $participant->utilisateur->idUtilisateur, 'evenement' => $evenement->idEvenement]) }}">
                            {{ $participant->username }}
                        </a>
                    @else
                        {{ $participant->username }}
                    @endif
                </h3>
                @can('gerer-evenements')
                    @if ($participant->email)
                        <p>{{ __('ui.accounts.email') }} : <a href="mailto:{{ $participant->email }}">{{ $participant->email }}</a></p>
                    @endif
                    @if ($participant->telephone)
                        <p>{{ __('ui.accounts.phone') }} : <a href="tel:{{ $participant->telephone }}">{{ $participant->telephone }}</a></p>
                    @endif
                    <div class="action-row">
                        <a class="button button-secondary"
                           href="{{ route('evenements.participants.edit', [$evenement->idEvenement, $participant->idParticipant]) }}">
                            {{ __('ui.participants.edit') }}
                        </a>
                        <form action="{{ route('evenements.participants.destroy', [$evenement->idEvenement, $participant->idParticipant]) }}" method="post">
                            @csrf
                            @method('DELETE')
                            <button class="button-danger" type="submit">{{ __('ui.participants.remove') }}</button>
                        </form>
                    </div>
                @endcan
            </article>
        @empty
            <p>{{ __('ui.participants.none_for_event') }}</p>
        @endforelse
    </section>
@endsection
