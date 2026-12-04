import axios from 'axios';

export const api = axios.create({
    baseURL: '/api',
    headers: {
        Accept: 'application/json',
    },
});

export async function fetchEvents(page, signal) {
    const response = await api.get('/evenements', {
        params: { page },
        signal,
    });

    // Refuse une réponse API mal formée avant qu'elle atteigne les composants.
    if (!Array.isArray(response.data?.data)) {
        throw new Error('Invalid event list response');
    }

    return response.data;
}

export async function fetchEvent(id, signal) {
    // Encode l'identifiant et transmet le signal pour annuler une requête obsolète.
    const response = await api.get(`/evenements/${encodeURIComponent(id)}`, { signal });

    if (!response.data?.data || typeof response.data.data !== 'object') {
        throw new Error('Invalid event response');
    }

    return response.data.data;
}
