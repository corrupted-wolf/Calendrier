@extends('layouts.app')

@section('title', __('ui.react_calendar.app_title'))

@section('content')
    @php
        $reactCopy = [
            'locale' => app()->getLocale(),
            'eyebrow' => __('ui.react_calendar.eyebrow'),
            'listTitle' => __('ui.react_calendar.list_title'),
            'listDescription' => __('ui.react_calendar.list_description'),
            'detailEyebrow' => __('ui.react_calendar.detail_eyebrow'),
            'loading' => __('ui.react_calendar.loading'),
            'listError' => __('ui.react_calendar.list_error'),
            'detailError' => __('ui.react_calendar.detail_error'),
            'empty' => __('ui.react_calendar.empty'),
            'notFound' => __('ui.react_calendar.not_found'),
            'retry' => __('ui.react_calendar.retry'),
            'page' => __('ui.react_calendar.page'),
            'previous' => __('ui.react_calendar.previous'),
            'next' => __('ui.react_calendar.next'),
            'pagination' => __('ui.react_calendar.pagination'),
            'location' => __('ui.events.location'),
            'startDate' => __('ui.events.start_date'),
            'endDate' => __('ui.events.end_date'),
            'creator' => __('ui.react_calendar.creator'),
            'noValue' => __('ui.common.no_value'),
            'backToList' => __('ui.react_calendar.back_to_list'),
            'statuses' => [
                'planifie' => __('ui.events.status_planned'),
                'en_cours' => __('ui.events.status_in_progress'),
                'termine' => __('ui.events.status_completed'),
                'annule' => __('ui.events.status_cancelled'),
            ],
        ];
    @endphp

    <div id="react-calendar-app" data-copy="{{ json_encode($reactCopy, JSON_HEX_APOS | JSON_HEX_QUOT) }}"></div>
    @vite('resources/js/react-calendar.jsx')
@endsection
