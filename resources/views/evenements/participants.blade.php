@extends('layouts.app')

@section('title', __('ui.participants.add_title'))

@section('content')
    {{-- Propose deux parcours d'inscription : compte existant ou invité sans compte. --}}
    <p><a href="{{ route('evenements.show', $evenement->idEvenement) }}">{{ __('ui.participants.back') }}</a></p>
    <h1>{{ __('ui.participants.add_title') }}</h1>
    <p>{{ __('ui.participants.choose', ['event' => $evenement->titre]) }}</p>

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

    <article>
        <h2>{{ __('ui.participants.add_guest') }}</h2>
        <form action="{{ route('evenements.participants.store', $evenement->idEvenement) }}" method="post">
            @csrf
            <label for="username">{{ __('ui.participants.name') }}</label>
            <input id="username" name="username" maxlength="100" required value="{{ old('username') }}">
            @error('username')<p role="alert">{{ $message }}</p>@enderror

            <label for="email">{{ __('ui.accounts.email') }}</label>
            <input id="email" name="email" type="email" maxlength="100" value="{{ old('email') }}">
            @error('email')<p role="alert">{{ $message }}</p>@enderror

            <label for="telephone">{{ __('ui.accounts.phone') }}</label>
            <input id="telephone" name="telephone" maxlength="20" value="{{ old('telephone') }}">
            @error('telephone')<p role="alert">{{ $message }}</p>@enderror

            <button type="submit">{{ __('ui.participants.add_button') }}</button>
        </form>
    </article>

    {{-- La liste paginée et les inscriptions existantes sont fournies par EvenementController. --}}
    @if ($utilisateurs->isEmpty())
        <p>{{ __('ui.participants.none') }}</p>
    @else
        <h2>{{ __('ui.participants.add_account') }}</h2>
        <table>
            <thead>
                <tr>
                    <th>{{ __('ui.participants.account') }}</th>
                    <th>{{ __('ui.participants.name') }}</th>
                    <th>{{ __('ui.participants.role') }}</th>
                    <th>{{ __('ui.participants.action') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($utilisateurs as $utilisateur)
                    <tr>
                        <td>{{ $utilisateur->nomUtilisateur }}</td>
                        <td>{{ trim(($utilisateur->prenom ?? '').' '.($utilisateur->nom ?? '')) ?: '—' }}</td>
                        <td>{{ ['client' => __('ui.participants.client'), 'employe' => __('ui.participants.employee'), 'administrateur' => __('ui.participants.administrator')][$utilisateur->role] ?? $utilisateur->role }}</td>
                        <td>
                            @if ($participantsAssocies->contains($utilisateur->idUtilisateur))
                                {{ __('ui.participants.already_added') }}
                            @else
                                <form action="{{ route('evenements.participants.store', $evenement->idEvenement) }}" method="post">
                                    @csrf
                                    <input type="hidden" name="idUtilisateur" value="{{ $utilisateur->idUtilisateur }}">
                                    <button type="submit">{{ __('ui.participants.add_button') }}</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $utilisateurs->links() }}
    @endif
@endsection
