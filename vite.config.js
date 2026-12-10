import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/css/filament/painel/theme.css',
                'resources/js/filament/painel/table-scroll-sync.js',
                'resources/js/filament/painel/push-notifications.js',
                'resources/css/site.css',
            ],
            refresh: true,
            fonts: [
                bunny('Instrument Sans', {
                    weights: [400, 500, 600],
                }),
                // Theme fonts of customer sites (App\PageBuilder\Theme::FONTS).
                ...['Inter', 'Poppins', 'Montserrat', 'DM Sans', 'Lato', 'Open Sans', 'Playfair Display', 'Merriweather'].map(
                    (family) => bunny(family, { weights: [400, 600, 700] }),
                ),
            ],
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
