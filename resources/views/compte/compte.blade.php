@extends('layouts.app')

@section('title', 'Utilisateur : '.$utilisateur->nomUtilisateur)

@section('content')
    {{-- Profil public traité par UtilisateurController@show; les coordonnées privées sont masquées. --}}
    <h1>{{ $utilisateur->nomUtilisateur }}</h1>
    <article>
        <p><strong>{{ __('ui.accounts.identifier') }} :</strong> {{ $utilisateur->nomUtilisateur }}</p>
        <p><strong>{{ __('ui.accounts.last_name') }} :</strong> {{ $utilisateur->nom ?? __('ui.common.no_value') }}</p>
        @if ($utilisateur->email)
            <p><strong>{{ __('ui.accounts.email') }} :</strong> {{ $utilisateur->email }}</p>
        @endif
        <p><strong>{{ __('ui.accounts.role') }} :</strong> {{ $utilisateur->role ?? __('ui.common.no_value') }}</p>
    </article>
@endsection