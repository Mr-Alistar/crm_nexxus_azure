import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                // CSS globales y por pantalla (deben declararse para que entren al manifest de producción)
                'resources/css/app.css',
                'resources/css/dashboard.css',
                'resources/css/catalogos.css',
                'resources/css/advisors.css',
                'resources/css/announcements.css',
                'resources/css/applications.css',
                'resources/css/prospects.css',
                'resources/css/modalProspects.css',
                'resources/css/modalBitacora.css',
                'resources/css/reports.css',
                // JS
                'resources/js/app.js',
                'resources/js/auth/auth.js' // 👈 Registrado para solucionar el error 500
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
    server: {
        host: '127.0.0.1',
        port: 5173,
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});