@extends('layouts.app')

@section('title', __('ui.accounts.delete'))

@section('content')
    {{-- Étape de confirmation avant Admin\CompteController@destroy. --}}
    <h1>{{ __('ui.accounts.delete') }}</h1>

    @if ($errors->any())
        <div role="alert">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <p>
        {{ __('ui.accounts.delete_question', ['account' => $utilisateur->nomUtilisateur]) }}
        {{ __('ui.accounts.irreversible') }}
    </p>

    <form action="{{ route('admin.comptes.destroy', $utilisateur->idUtilisateur) }}" method="post">
        @csrf
        @method('DELETE')
        <button type="submit">{{ __('ui.accounts.delete_confirm') }}</button>
        <a href="{{ route('admin.comptes.index') }}">{{ __('ui.accounts.cancel') }}</a>
    </form>
@endsection
