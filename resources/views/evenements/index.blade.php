@extends('layouts.app')

@section('title', __('ui.events.title'))

@section('content')
    {{-- La liste vient de EvenementController@index; le rôle décide si les actions apparaissent. --}}
    <div class="page-heading">
        <div>
            <p class="eyebrow">{{ __('ui.app.name') }}</p>
            <h1>{{ __('ui.events.title') }}</h1>
        </div>
        @can('gerer-evenements')
            <a class="button" href="{{ route('evenements.create') }}">{{ __('ui.events.create') }}</a>
        @endcan
    </div>
<p>allo</p>
    <form id="recherche-evenements" action="{{ route('evenements.index') }}" method="get"
          data-json-url="{{ route('evenements.search') }}">
        <label for="terme">{{ __('ui.search.label') }}</label>
        <input id="terme" name="terme" type="search" minlength="2" maxlength="50"
               value="{{ old('terme', request('terme')) }}" aria-describedby="erreurs-recherche">
        <button type="submit">{{ __('ui.search.submit') }}</button>
        <div id="erreurs-recherche" role="alert">@error('terme'){{ $message }}@enderror</div>
    </form>

    <p id="etat-recherche" role="status" aria-live="polite"></p>
    <section id="resultats-recherche" aria-label="{{ __('ui.search.results') }}" hidden>
        <ul id="liste-resultats-recherche"></ul>
    </section>

    @forelse ($evenements as $evenement)
        <article class="event-card">
            <h2>
                <a href="{{ route('evenements.show', $evenement->idEvenement) }}">
                    {{ $evenement->titre }}
                </a>
            </h2>
            @if ($evenement->description)
                <p>{{ $evenement->description }}</p>
            @endif
            <div class="event-meta">
                <span><strong>{{ __('ui.events.location') }} :</strong> {{ $evenement->lieu ?? __('ui.common.no_value') }}</span>
                <time datetime="{{ $evenement->dateDebut->toIso8601String() }}">
                    {{ $evenement->dateDebut->locale(app()->getLocale())->translatedFormat('D j M Y, H:i') }}
                </time>
                <span class="badge status-{{ $evenement->statut }}">
                    {{ $evenement->statutTraduit() }}
                </span>
            </div>
        </article>
    @empty
        <p>{{ __('ui.events.none') }}</p>
    @endforelse
@endsection

@push('scripts')
    {{-- Recherche rapide en JSON; le formulaire GET reste utilisable sans JavaScript. --}}
    <script>
        const formulaireRecherche = document.getElementById('recherche-evenements');
        const etatRecherche = document.getElementById('etat-recherche');
        const sectionResultats = document.getElementById('resultats-recherche');
        const listeResultats = document.getElementById('liste-resultats-recherche');

        formulaireRecherche.addEventListener('submit', async (event) => {
            event.preventDefault();

            const terme = formulaireRecherche.elements.terme.value.trim();
            if (terme.length < 2 || terme.length > 50) {
                formulaireRecherche.elements.terme.reportValidity();
                etatRecherche.textContent = @json(__('ui.search.invalid'));
                return;
            }

            etatRecherche.textContent = @json(__('ui.search.loading'));
            sectionResultats.hidden = true;
            listeResultats.replaceChildren();

            const url = new URL(formulaireRecherche.dataset.jsonUrl, window.location.origin);
            url.searchParams.set('terme', terme);

            try {
                const reponse = await fetch(url, {
                    headers: { Accept: 'application/json' },
                });
                if (!reponse.ok) {
                    throw new Error(@json(__('ui.search.failed')));
                }

                const resultats = await reponse.json();
                if (!Array.isArray(resultats)) {
                    throw new Error(@json(__('ui.search.invalid_response')));
                }

                if (resultats.length === 0) {
                    etatRecherche.textContent = @json(__('ui.search.empty'));
                    return;
                }

                for (const resultat of resultats) {
                    const element = document.createElement('li');
                    const lien = document.createElement('a');
                    lien.href = resultat.url;
                    lien.textContent = resultat.titre;
                    element.append(lien);

                    const details = [resultat.lieu, resultat.dateDebut].filter(Boolean).join(' — ');
                    if (details) {
                        element.append(document.createTextNode(` (${details})`));
                    }

                    listeResultats.append(element);
                }

                sectionResultats.hidden = false;
                const messageNombre = resultats.length === 1
                    ? @json(__('ui.search.count_one'))
                    : @json(__('ui.search.count_other'));
                etatRecherche.textContent = messageNombre.replace(':count', resultats.length);
            } catch {
                etatRecherche.textContent = @json(__('ui.search.error'));
            }
        });
    </script>
@endpush
