@extends('layouts.app')

@section('title', __('ui.events.delete'))

@section('content')
    {{-- Cette confirmation mène à la suppression de l'événement et de son fichier associé. --}}
    <p><a href="{{ route('evenements.show', $evenement->idEvenement) }}">{{ __('ui.events.back') }}</a></p>
    <h1>{{ __('ui.events.delete') }}</h1>
    <p>{{ __('ui.events.delete_question', ['event' => $evenement->titre]) }}</p>
    <p>{{ __('ui.accounts.irreversible') }}</p>

    <form action="{{ route('evenements.destroy', $evenement->idEvenement) }}" method="post">
        @csrf
        @method('DELETE')
        <button class="button-danger" type="submit">{{ __('ui.events.delete') }}</button>
        <a class="button button-secondary" href="{{ route('evenements.show', $evenement->idEvenement) }}">
            {{ __('ui.accounts.cancel') }}
        </a>
    </form>
@endsection
