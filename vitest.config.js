import { defineConfig } from 'vitest/config';
import react from '@vitejs/plugin-react';

export default defineConfig({
    plugins: [react()],
    test: {
        // jsdom fournit un DOM léger pour tester les composants sans navigateur.
        environment: 'jsdom',
    },
});
