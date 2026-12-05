import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

// Fonts are downloaded at build time and served from /build,
// so visitors never hit a third-party font CDN.
const subsets = ['latin', 'cyrillic'];

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
            fonts: [
                bunny('Cormorant Garamond', { weights: [500, 600], styles: ['normal', 'italic'], subsets }),
                bunny('Manrope', { weights: [400, 500, 600, 700], subsets }),
            ],
        }),
        tailwindcss(),
    ],
    server: {
        // Set in compose.yaml: inside Docker the dev server listens on all interfaces,
        // while the browser on the host reaches it through localhost.
        host: process.env.VITE_DEV_SERVER_HOST,
        hmr: process.env.VITE_HMR_HOST ? { host: process.env.VITE_HMR_HOST } : undefined,
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
