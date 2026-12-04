import { useEffect, useState } from 'react';
import { Link, useParams } from 'react-router-dom';
import { fetchEvent } from '../services/api.js';

export default function EventDetailPage({ copy }) {
    const { id } = useParams();
    const [event, setEvent] = useState(null);
    const [loading, setLoading] = useState(true);
    const [notFound, setNotFound] = useState(false);
    const [error, setError] = useState('');

    useEffect(() => {
        // Réinitialise l'état et annule l'ancien chargement lors d'un changement d'identifiant.
        const controller = new AbortController();
        setEvent(null);
        setLoading(true);
        setNotFound(false);
        setError('');

        fetchEvent(id, controller.signal)
            .then(setEvent)
            .catch((requestError) => {
                if (!controller.signal.aborted) {
                    // Distingue l'absence de ressource d'une panne réseau ou serveur.
                    if (requestError.response?.status === 404) {
                        setNotFound(true);
                    } else {
                        setError(copy.detailError);
                    }
                }
            })
            .finally(() => {
                if (!controller.signal.aborted) {
                    setLoading(false);
                }
            });

        return () => controller.abort();
    }, [copy.detailError, id]);

    return (
        <section className="react-calendar" aria-labelledby="react-event-heading">
            <p className="react-calendar-back">
                <Link to="/">{copy.backToList}</Link>
            </p>

            {loading && <p className="react-calendar-state" role="status">{copy.loading}</p>}

            {!loading && notFound && (
                <p className="react-calendar-state">{copy.notFound}</p>
            )}

            {!loading && error && (
                <p className="react-calendar-state react-calendar-error" role="alert">{error}</p>
            )}

            {!loading && !notFound && !error && event && (
                <article className="react-event-detail">
                    <p className="react-calendar-eyebrow">{copy.detailEyebrow}</p>
                    <h1 id="react-event-heading">{event.titre}</h1>
                    <span className={`badge status-${event.statut}`}>
                        {copy.statuses[event.statut] ?? event.statut}
                    </span>
                    {event.description && <p className="react-event-description">{event.description}</p>}
                    <dl className="react-event-facts">
                        <div>
                            <dt>{copy.location}</dt>
                            <dd>{event.lieu || copy.noValue}</dd>
                        </div>
                        <div>
                            <dt>{copy.startDate}</dt>
                            <dd>{new Date(event.date_debut).toLocaleString(copy.locale)}</dd>
                        </div>
                        <div>
                            <dt>{copy.endDate}</dt>
                            <dd>{event.date_fin ? new Date(event.date_fin).toLocaleString(copy.locale) : copy.noValue}</dd>
                        </div>
                        {event.createur && (
                            <div>
                                <dt>{copy.creator}</dt>
                                <dd>{event.createur.identifiant}</dd>
                            </div>
                        )}
                    </dl>
                </article>
            )}
        </section>
    );
}
