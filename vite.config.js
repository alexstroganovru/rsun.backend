import {defineConfig} from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';
import tailwindcss from '@tailwindcss/vite'

export default defineConfig({
    build: {
        outDir: 'public/build',
        assetsDir: '',
        emptyOutDir: true,
        manifest: true,
    },
    plugins: [
        tailwindcss(),
        laravel({
            publicDirectory: 'public',
            buildDirectory: 'build',
            input: [
                __dirname + '/resources/js/app.js'
            ],
            refresh: true,
        }),
        vue({
            template: {
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                },
            },
        }),
    ],
});
