@extends('layouts.app')

@section('title', __('ui.participants.add_title'))

@section('content')
    <p><a href="{{ route('evenements.show', $evenement->idEvenement) }}">{{ __('ui.participants.back') }}</a></p>
    <h1>{{ __('ui.participants.add_title') }}</h1>
    <p>{{ __('ui.participants.choose', ['event' => $evenement->titre]) }}</p>

    @if ($utilisateurs->isEmpty())
        <p>{{ __('ui.participants.none') }}</p>
    @else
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
