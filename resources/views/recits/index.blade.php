@extends('layouts.app')

@section('title', __('ui.stories.title'))

@section('content')
    {{-- Résumé des récits; les libellés viennent des fichiers de traduction fr/en. --}}
    @php
        $recits = [
            [
                'titre' => __('ui.stories.dates.title'),
                'description' => __('ui.stories.dates.description'),
            ],
            [
                'titre' => __('ui.stories.events.title'),
                'description' => __('ui.stories.events.description'),
                'lien' => __('ui.stories.events_link'),
            ],
            [
                'titre' => __('ui.stories.participants.title'),
                'description' => __('ui.stories.participants.description'),
            ],
            [
                'titre' => __('ui.stories.event_details.title'),
                'description' => __('ui.stories.event_details.description'),
            ],
            [
                'titre' => __('ui.stories.manage_events.title'),
                'description' => __('ui.stories.manage_events.description'),
                'lien' => __('ui.stories.create_link'),
            ],
            [
                'titre' => __('ui.stories.add_participants.title'),
                'description' => __('ui.stories.add_participants.description'),
            ],
            [
                'titre' => __('ui.stories.edit_participants.title'),
                'description' => __('ui.stories.edit_participants.description'),
            ],
            [
                'titre' => __('ui.stories.manage_accounts.title'),
                'description' => __('ui.stories.manage_accounts.description'),
                'lien' => __('ui.stories.accounts_link'),
            ],
            [
                'titre' => __('ui.stories.manage_employees.title'),
                'description' => __('ui.stories.manage_employees.description'),
                'lien' => __('ui.stories.accounts_link'),
            ],
        ];
    @endphp

    <div class="page-heading">
        <div>
            <p class="eyebrow">{{ __('ui.app.name') }}</p>
            <h1>{{ __('ui.stories.title') }}</h1>
        </div>
        <a class="button button-secondary" href="{{ route('evenements.index') }}">{{ __('ui.stories.events_link') }}</a>
    </div>

    <div class="story-list">
        @foreach ($recits as $index => $recit)
            <article class="story-card">
                <div class="story-heading">
                    <h2>{{ $index + 1 }}. {{ $recit['titre'] }}</h2>
                    <span class="badge status-termine">{{ __('ui.stories.completed') }}</span>
                </div>
                <p>{{ $recit['description'] }}</p>
                @if (! empty($recit['url']))
                    <a href="{{ $recit['url'] }}">{{ $recit['lien'] }}</a>
                @endif
            </article>
        @endforeach
    </div>
@endsection
