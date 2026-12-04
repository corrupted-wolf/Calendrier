import { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import { fetchEvents } from '../services/api.js';

export default function EventListPage({ copy }) {
    const [page, setPage] = useState(1);
    const [events, setEvents] = useState([]);
    const [pagination, setPagination] = useState(null);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState('');
    const [reload, setReload] = useState(0);

    useEffect(() => {
        // Annule la requête si la page ou le numéro de page change avant sa réponse.
        const controller = new AbortController();
        setLoading(true);
        setError('');

        fetchEvents(page, controller.signal)
            .then((result) => {
                setEvents(result.data);
                setPagination(result.meta);
            })
            .catch(() => {
                if (!controller.signal.aborted) {
                    setError(copy.listError);
                }
            })
            .finally(() => {
                if (!controller.signal.aborted) {
                    setLoading(false);
                }
            });

        return () => controller.abort();
    }, [copy.listError, page, reload]);

    return (
        <section className="react-calendar" aria-labelledby="react-events-heading">
            <header className="react-calendar-heading">
                <div>
                    <p className="react-calendar-eyebrow">{copy.eyebrow}</p>
                    <h1 id="react-events-heading">{copy.listTitle}</h1>
                    <p>{copy.listDescription}</p>
                </div>
                {!loading && !error && pagination && (
                    <span className="react-calendar-count">
                        {copy.page} {pagination.current_page} / {pagination.last_page}
                    </span>
                )}
            </header>

            {/* Un seul état est rendu à la fois : chargement, erreur, vide ou résultats. */}
            {loading && <p className="react-calendar-state" role="status">{copy.loading}</p>}

            {!loading && error && (
                <div className="react-calendar-state react-calendar-error" role="alert">
                    <p>{error}</p>
                    <button className="button button-secondary" onClick={() => setReload((current) => current + 1)}>
                        {copy.retry}
                    </button>
                </div>
            )}

            {!loading && !error && events.length === 0 && (
                <p className="react-calendar-state">{copy.empty}</p>
            )}

            {!loading && !error && events.length > 0 && (
                <>
                    <div className="react-event-list">
                        {events.map((event) => (
                            <article className="react-event-card" key={event.id}>
                                <div className="react-event-card-heading">
                                    <h2>
                                        <Link to={`/evenements/${event.id}`}>{event.titre}</Link>
                                    </h2>
                                    <span className={`badge status-${event.statut}`}>
                                        {copy.statuses[event.statut] ?? event.statut}
                                    </span>
                                </div>
                                {event.description && <p>{event.description}</p>}
                                <p className="react-event-meta">
                                    <span><strong>{copy.location}:</strong> {event.lieu || copy.noValue}</span>
                                    <time dateTime={event.date_debut}>
                                        {new Date(event.date_debut).toLocaleString(copy.locale)}
                                    </time>
                                </p>
                            </article>
                        ))}
                    </div>

                    {pagination && pagination.last_page > 1 && (
                        <nav className="react-calendar-pagination" aria-label={copy.pagination}>
                            <button
                                className="button button-secondary"
                                disabled={!pagination.prev_page_url}
                                onClick={() => setPage((current) => current - 1)}
                            >
                                {copy.previous}
                            </button>
                            <span>{copy.page} {pagination.current_page} / {pagination.last_page}</span>
                            <button
                                className="button button-secondary"
                                disabled={!pagination.next_page_url}
                                onClick={() => setPage((current) => current + 1)}
                            >
                                {copy.next}
                            </button>
                        </nav>
                    )}
                </>
            )}
        </section>
    );
}
