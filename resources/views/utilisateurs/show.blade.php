@extends('layouts.app')

@section('title', __('ui.accounts.profile', ['account' => $utilisateur->nomUtilisateur]))

@section('content')
    {{-- Profil consultable; les coordonnées privées sont masquées aux visiteurs. --}}
    <h1>{{ $utilisateur->nomUtilisateur }}</h1>
    <article>
        <p><strong>{{ __('ui.accounts.identifier') }} :</strong> {{ $utilisateur->nomUtilisateur }}</p>
        <p><strong>{{ __('ui.accounts.first_name') }} :</strong> {{ $utilisateur->prenom ?? __('ui.common.no_value') }}</p>
        <p><strong>{{ __('ui.accounts.last_name') }} :</strong> {{ $utilisateur->nom ?? __('ui.common.no_value') }}</p>
        <p><strong>{{ __('ui.accounts.role') }} :</strong> {{ $utilisateur->role ?? __('ui.common.no_value') }}</p>
        @can('gerer-evenements')
            @if ($utilisateur->email)
                <p><strong>{{ __('ui.accounts.email') }} :</strong> <a href="mailto:{{ $utilisateur->email }}">{{ $utilisateur->email }}</a></p>
            @endif
            @if ($utilisateur->telephone)
                <p><strong>{{ __('ui.accounts.phone') }} :</strong> <a href="tel:{{ $utilisateur->telephone }}">{{ $utilisateur->telephone }}</a></p>
            @endif
        @endcan
    </article>

    @if ($idEvenement)
        <a href="{{ route('evenements.show', $idEvenement) }}">{{ __('ui.events.back') }}</a>
    @else
        <a href="{{ route('evenements.index') }}">{{ __('ui.events.back') }}</a>
    @endif
@endsection
