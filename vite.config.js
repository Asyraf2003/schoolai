import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/index.css',
                'resources/js/index.js',
                'resources/css/ppdb.css',
                'resources/js/ppdb.js',
                'resources/css/coming-soon.css',
                'resources/js/coming-soon.js',
                'resources/css/admin.css',
                'resources/css/portal.css',
                'resources/js/admin.js',
            ],
            refresh: false,
        }),
    ],
});
