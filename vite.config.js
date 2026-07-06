import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
            ],
            refresh: true,
        }),
    ],

    server: {
        // Allow HMR from any host (required when running inside Docker)
        host: '0.0.0.0',
        port: 5173,
        hmr: {
            // Browser must reach Vite through the Docker host
            host: 'localhost',
        },
    },
});
