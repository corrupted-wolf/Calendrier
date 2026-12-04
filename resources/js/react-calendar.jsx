import React from 'react';
import { createRoot } from 'react-dom/client';
import { BrowserRouter, Navigate, Route, Routes } from 'react-router-dom';
import EventDetailPage from './react/pages/EventDetailPage.jsx';
import EventListPage from './react/pages/EventListPage.jsx';
import '../css/react-calendar.css';

const rootElement = document.getElementById('react-calendar-app');

if (rootElement) {
    // Blade fournit les textes déjà traduits pour garder React aligné sur la langue du site.
    const copy = JSON.parse(rootElement.dataset.copy);

    createRoot(rootElement).render(
        <React.StrictMode>
            {/* Le préfixe correspond à la route Laravel qui sert l'application React. */}
            <BrowserRouter basename="/app">
                <Routes>
                    <Route path="/" element={<EventListPage copy={copy} />} />
                    <Route path="/evenements/:id" element={<EventDetailPage copy={copy} />} />
                    <Route path="*" element={<Navigate to="/" replace />} />
                </Routes>
            </BrowserRouter>
        </React.StrictMode>,
    );
}
