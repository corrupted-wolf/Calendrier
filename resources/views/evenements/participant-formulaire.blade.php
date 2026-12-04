@extends('layouts.app')

@section('title', __('ui.participants.edit'))

@section('content')
    {{-- Modifie les coordonnées du participant lié à cet événement, sans supprimer son compte. --}}
    <p><a href="{{ route('evenements.show', $evenement->idEvenement) }}">{{ __('ui.participants.back') }}</a></p>
    <h1>{{ __('ui.participants.edit') }}</h1>
    <p>{{ $evenement->titre }}</p>

    @if ($errors->any())
        <div role="alert">
            <h2>{{ __('ui.accounts.form_errors') }}</h2>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('evenements.participants.update', [$evenement->idEvenement, $participant->idParticipant]) }}"
          method="post">
        @csrf
        @method('PUT')

        <label for="username">{{ __('ui.participants.name') }}</label>
        <input id="username" name="username" maxlength="100" required
               value="{{ old('username', $participant->username) }}">
        @error('username')<p role="alert">{{ $message }}</p>@enderror

        <label for="email">{{ __('ui.accounts.email') }}</label>
        <input id="email" name="email" type="email" maxlength="100"
               value="{{ old('email', $participant->email) }}">
        @error('email')<p role="alert">{{ $message }}</p>@enderror

        <label for="telephone">{{ __('ui.accounts.phone') }}</label>
        <input id="telephone" name="telephone" maxlength="20"
               value="{{ old('telephone', $participant->telephone) }}">
        @error('telephone')<p role="alert">{{ $message }}</p>@enderror

        <button type="submit">{{ __('ui.participants.save') }}</button>
    </form>
@endsection
