@extends('layouts.app')

@section('title', $methode === 'POST' ? __('ui.events.create') : __('ui.events.edit'))

@section('content')
    {{-- Même formulaire pour créer ou modifier; action et méthode viennent du contrôleur. --}}
    <p><a href="{{ $evenement->exists ? route('evenements.show', $evenement->idEvenement) : route('evenements.index') }}">
        {{ __('ui.events.back') }}
    </a></p>
    <h1>{{ $methode === 'POST' ? __('ui.events.create') : __('ui.events.edit') }}</h1>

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

    {{-- La suppression du fichier est une action distincte de l'enregistrement de l'événement. --}}
    @if ($evenement->planFichier)
        <form id="formulaire-suppression-plan"
              action="{{ route('evenements.plan.destroy', $evenement->idEvenement) }}" method="post">
            @csrf
            @method('DELETE')
        </form>
    @endif

    <form id="formulaire-evenement" action="{{ $action }}" method="post" enctype="multipart/form-data">
        @csrf
        @if ($methode !== 'POST')
            @method($methode)
        @endif

        <label for="titre">{{ __('ui.events.title_label') }}</label>
        <input id="titre" name="titre" maxlength="100" required
               value="{{ old('titre', $evenement->titre) }}">
        @error('titre')<p role="alert">{{ $message }}</p>@enderror

        <label for="description">{{ __('ui.events.description') }}</label>
        <textarea id="description" name="description" rows="5">{{ old('description', $evenement->description) }}</textarea>
        @error('description')<p role="alert">{{ $message }}</p>@enderror

        <label for="lieu">{{ __('ui.events.location') }}</label>
        <input id="lieu" name="lieu" maxlength="100" value="{{ old('lieu', $evenement->lieu) }}">
        @error('lieu')<p role="alert">{{ $message }}</p>@enderror

        <label for="dateDebut">{{ __('ui.events.start_date') }}</label>
        <input id="dateDebut" name="dateDebut" type="datetime-local" required
               value="{{ old('dateDebut', $evenement->dateDebut?->format('Y-m-d\TH:i')) }}">
        @error('dateDebut')<p role="alert">{{ $message }}</p>@enderror

        <label for="dateFin">{{ __('ui.events.end_date') }}</label>
        <input id="dateFin" name="dateFin" type="datetime-local"
               value="{{ old('dateFin', $evenement->dateFin?->format('Y-m-d\TH:i')) }}">
        @error('dateFin')<p role="alert">{{ $message }}</p>@enderror

        <label for="statut">{{ __('ui.events.status') }}</label>
        <select id="statut" name="statut" required>
            @foreach (['planifie' => __('ui.events.status_planned'), 'en_cours' => __('ui.events.status_in_progress'), 'termine' => __('ui.events.status_completed'), 'annule' => __('ui.events.status_cancelled')] as $value => $label)
                <option value="{{ $value }}" @selected(old('statut', $evenement->statut ?? 'planifie') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('statut')<p role="alert">{{ $message }}</p>@enderror

        <label for="plan">{{ __('ui.events.plan_file') }}</label>
        <p>{{ __('ui.events.plan_file_help') }}</p>
        <input id="plan" name="plan" type="file" accept=".txt,text/plain">
        @error('plan')<p role="alert">{{ $message }}</p>@enderror

        @if ($evenement->planFichier)
            <p>
                {{ __('ui.events.current_plan') }}
                <a href="{{ route('evenements.plan.download', $evenement->idEvenement) }}">
                    {{ __('ui.events.download_plan') }}
                </a>
            </p>
            <button type="submit" form="formulaire-suppression-plan">
                <span aria-hidden="true">🗑</span> {{ __('ui.events.delete_plan') }}
            </button>
        @endif

        <button type="submit">{{ $methode === 'POST' ? __('ui.events.create') : __('ui.accounts.save') }}</button>
    </form>
@endsection
