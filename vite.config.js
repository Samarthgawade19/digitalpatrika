import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    // IPv4 on purpose: a CSP source like http://[::1]:5173 is invalid, so the dev server must not bind to ::1.
    server: { host: '127.0.0.1' },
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
                'resources/css/templates/mangal.css',
                'resources/css/templates/kamal.css',
                'resources/css/templates/paithani.css',
                'resources/css/templates/chandani.css',
                'resources/css/templates/phulora.css',
                'resources/css/templates/suvarna.css',
                'resources/css/templates/kokan.css',
                'resources/css/templates/rangoli.css',
                'resources/css/templates/samai.css',
                'resources/css/templates/shubhra.css',
                'resources/css/templates/pichwai.css',
                'resources/css/templates/gajraj.css',
                'resources/css/templates/peshwai.css',
                'resources/css/templates/mehendi.css',
                'resources/css/templates/makhmal.css',
                'resources/css/templates/sheeshmahal.css',
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
