@extends('layouts.app')

@section('title', $methode === 'POST' ? __('ui.accounts.create') : __('ui.accounts.edit'))

@section('content')
    {{-- Formulaire partagé création/modification; le contrôleur fournit l'action cible. --}}
    <h1>{{ $methode === 'POST' ? __('ui.accounts.create') : __('ui.accounts.edit') }}</h1>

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

    <form action="{{ $action }}" method="post">
        @csrf
        @if ($methode !== 'POST')
            @method($methode)
        @endif

        <label for="nomUtilisateur">{{ __('ui.accounts.username') }}</label>
        <input id="nomUtilisateur" name="nomUtilisateur" required maxlength="50"
               value="{{ old('nomUtilisateur', $utilisateur->nomUtilisateur) }}">
        @error('nomUtilisateur')<p role="alert">{{ $message }}</p>@enderror

        {{-- En modification, un champ vide conserve le mot de passe déjà haché. --}}
        <label for="password">
            {{ __('ui.accounts.password') }} {{ $methode === 'POST' ? '' : __('ui.accounts.keep_password') }}
        </label>
        <input id="password" name="password" type="password" maxlength="255"
               @required($methode === 'POST')>
        @error('password')<p role="alert">{{ $message }}</p>@enderror

        <label for="password_confirmation">{{ __('ui.accounts.password_confirmation') }}</label>
        <input id="password_confirmation" name="password_confirmation" type="password" maxlength="255">

        <label for="prenom">{{ __('ui.accounts.first_name') }}</label>
        <input id="prenom" name="prenom" maxlength="50" value="{{ old('prenom', $utilisateur->prenom) }}">
        @error('prenom')<p role="alert">{{ $message }}</p>@enderror

        <label for="nom">{{ __('ui.accounts.last_name') }}</label>
        <input id="nom" name="nom" maxlength="50" value="{{ old('nom', $utilisateur->nom) }}">
        @error('nom')<p role="alert">{{ $message }}</p>@enderror

        <label for="email">{{ __('ui.accounts.email') }}</label>
        <input id="email" name="email" type="email" maxlength="100" value="{{ old('email', $utilisateur->email) }}">
        @error('email')<p role="alert">{{ $message }}</p>@enderror

        <label for="telephone">{{ __('ui.accounts.phone') }}</label>
        <input id="telephone" name="telephone" maxlength="20" value="{{ old('telephone', $utilisateur->telephone) }}">
        @error('telephone')<p role="alert">{{ $message }}</p>@enderror

        <label for="role">{{ __('ui.accounts.role') }}</label>
        <select id="role" name="role" required>
            @foreach (['client' => __('ui.participants.client'), 'employe' => __('ui.participants.employee'), 'administrateur' => __('ui.participants.administrator')] as $value => $label)
                <option value="{{ $value }}" @selected(old('role', $utilisateur->role ?? 'client') === $value)>
                    {{ $label }}
                </option>
            @endforeach
        </select>
        @error('role')<p role="alert">{{ $message }}</p>@enderror

        <button type="submit">{{ $methode === 'POST' ? __('ui.accounts.create_button') : __('ui.accounts.save') }}</button>
        <a href="{{ route('admin.comptes.index') }}">{{ __('ui.accounts.cancel') }}</a>
    </form>
@endsection
