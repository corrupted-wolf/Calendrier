import '@testing-library/jest-dom/vitest';
import { cleanup, fireEvent, render, screen, act } from '@testing-library/react';
import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest';
import { MemoryRouter, Route, Routes } from 'react-router-dom';
import EventDetailPage from './EventDetailPage.jsx';
import EventListPage from './EventListPage.jsx';
import { fetchEvent, fetchEvents } from '../services/api.js';

vi.mock('../services/api.js', () => ({
    fetchEvent: vi.fn(),
    fetchEvents: vi.fn(),
}));

const copy = {
    locale: 'fr-CA',
    eyebrow: 'Calendrier',
    listTitle: 'Événements',
    listDescription: 'Les prochains événements',
    detailEyebrow: 'Détail',
    loading: 'Chargement...',
    listError: 'Erreur de chargement.',
    detailError: 'Erreur de chargement.',
    empty: 'Aucun événement.',
    notFound: 'Événement introuvable.',
    retry: 'Réessayer',
    page: 'Page',
    previous: 'Précédent',
    next: 'Suivant',
    pagination: 'Pagination',
    location: 'Lieu',
    startDate: 'Début',
    endDate: 'Fin',
    creator: 'Créateur',
    noValue: 'Non précisé',
    backToList: 'Retour à la liste',
    statuses: { planifie: 'Planifié' },
};

// Données utilisées dans les tests des deux pages.
const event = {
    id: 12,
    titre: 'Atelier React',
    description: 'Introduction aux composants.',
    lieu: 'Salle A',
    date_debut: '2026-12-10T09:00:00.000000Z',
    date_fin: null,
    statut: 'planifie',
    createur: { identifiant: 'employe' },
};

const makePage = (data, current = 1, last = 1) => ({
    data,
    meta: {
        current_page: current,
        last_page: last,
        prev_page_url: current > 1 ? '/?page=1' : null,
        next_page_url: current < last ? '/?page=2' : null,
    },
});

// Le routeur mémoire rend les liens et paramètres sans navigateur réel.
function renderListPage() {
    return render(<MemoryRouter><EventListPage copy={copy} /></MemoryRouter>);
}

function renderDetailPage() {
    return render(
        <MemoryRouter initialEntries={['/evenements/12']}>
            <Routes>
                <Route path="/evenements/:id" element={<EventDetailPage copy={copy} />} />
            </Routes>
        </MemoryRouter>,
    );
}

afterEach(cleanup);
beforeEach(() => vi.resetAllMocks());

describe('Page de liste', () => {
    it('affiche le chargement, les événements et la page suivante', async () => {
        let resolveFirstPage;
        fetchEvents
            .mockReturnValueOnce(new Promise((resolve) => { resolveFirstPage = resolve; }))
            .mockResolvedValueOnce(makePage([{ ...event, titre: 'Page suivante' }], 2, 2));

        renderListPage();
        expect(screen.getByRole('status')).toHaveTextContent(copy.loading);

        // Termine le chargement de la première page.
        await act(async () => resolveFirstPage(makePage([event], 1, 2)));
        expect(await screen.findByRole('link', { name: event.titre })).toHaveAttribute('href', '/evenements/12');

        fireEvent.click(screen.getByRole('button', { name: copy.next }));
        expect(await screen.findByRole('link', { name: 'Page suivante' })).toBeInTheDocument();
    });

    it('affiche un message si la liste est vide', async () => {
        fetchEvents.mockResolvedValue(makePage([]));

        renderListPage();

        expect(await screen.findByText(copy.empty)).toBeInTheDocument();
    });

    it('permet de réessayer après une erreur', async () => {
        fetchEvents
            .mockRejectedValueOnce(new Error('Erreur réseau'))
            .mockResolvedValueOnce(makePage([event]));

        renderListPage();
        fireEvent.click(await screen.findByRole('button', { name: copy.retry }));

        expect(await screen.findByRole('link', { name: event.titre })).toBeInTheDocument();
    });
});

describe('Page de détail', () => {
    it('affiche le chargement puis les détails de l’événement', async () => {
        let resolveEvent;
        fetchEvent.mockReturnValue(new Promise((resolve) => { resolveEvent = resolve; }));

        renderDetailPage();
        expect(screen.getByRole('status')).toHaveTextContent(copy.loading);

        await act(async () => resolveEvent(event));
        expect(await screen.findByRole('heading', { name: event.titre })).toBeInTheDocument();
        expect(screen.getByText(event.description)).toBeInTheDocument();
    });

    it('indique quand l’événement n’existe pas', async () => {
        fetchEvent.mockRejectedValue({ response: { status: 404 } });

        renderDetailPage();

        expect(await screen.findByText(copy.notFound)).toBeInTheDocument();
    });

    it('affiche un message si le chargement échoue', async () => {
        fetchEvent.mockRejectedValue(new Error('Erreur réseau'));

        renderDetailPage();

        expect(await screen.findByRole('alert')).toHaveTextContent(copy.detailError);
    });
});
