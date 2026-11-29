import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                // Dashboard / marketing bundle
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/js/checkout.js',
                'resources/js/print.js',
                // Public invitation pages: one small CSS per template + a tiny runtime
                'resources/js/invitation.js',
                'resources/css/templates/_base.css',
                'resources/css/templates/paramparik.css',
                'resources/css/templates/adhunik.css',
                'resources/css/templates/rajeshahi.css',
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
