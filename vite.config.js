import { defineConfig } from 'vite';
import path from 'path';
import laravel from 'laravel-vite-plugin';
import react from '@vitejs/plugin-react';

export default defineConfig({
    resolve: {
        alias: {
          '@fortawesome': path.resolve(__dirname, 'node_modules/@fortawesome'),
        },
      },
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/js/react/index.jsx',
            ],
            refresh: true,
        }),
        react(),
    ],
});
