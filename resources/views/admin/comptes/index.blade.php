@extends('layouts.app')

@section('title', __('ui.accounts.title'))

@section('content')
    {{-- Liste paginée alimentée par Admin\CompteController@index. --}}
    <h1>{{ __('ui.accounts.title') }}</h1>
    <p><a href="{{ route('admin.comptes.create') }}">{{ __('ui.accounts.create') }}</a></p>

    @if ($errors->any())
        <div role="alert">
            <h2>{{ __('ui.accounts.action_impossible') }}</h2>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($utilisateurs->isEmpty())
        <p>{{ __('ui.accounts.none') }}</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>{{ __('ui.accounts.identifier') }}</th>
                    <th>{{ __('ui.accounts.last_name') }}</th>
                    <th>{{ __('ui.accounts.email') }}</th>
                    <th>{{ __('ui.accounts.role') }}</th>
                    <th>{{ __('ui.accounts.actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($utilisateurs as $utilisateur)
                    <tr>
                        <td>{{ $utilisateur->nomUtilisateur }}</td>
                        <td>{{ trim(($utilisateur->prenom ?? '').' '.($utilisateur->nom ?? '')) ?: '—' }}</td>
                        <td>{{ $utilisateur->email ?? '—' }}</td>
                        <td>{{ ['client' => __('ui.participants.client'), 'employe' => __('ui.participants.employee'), 'administrateur' => __('ui.participants.administrator')][$utilisateur->role] ?? $utilisateur->role }}</td>
                        <td>
                            @if (auth()->user()->is($utilisateur))
                                {{ __('ui.accounts.your_account') }}
                            @else
                                    <a href="{{ route('admin.comptes.edit', $utilisateur->idUtilisateur) }}">{{ __('ui.accounts.edit') }}</a>
                                    <a href="{{ route('admin.comptes.confirm-delete', $utilisateur->idUtilisateur) }}">{{ __('ui.accounts.delete') }}</a>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $utilisateurs->links() }}
    @endif
@endsection
