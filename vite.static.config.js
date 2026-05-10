import { resolve } from 'node:path';
import { defineConfig } from 'vite';

export default defineConfig({
    root: 'static',
    base: '/',
    build: {
        outDir: '../dist',
        emptyOutDir: true,
        rollupOptions: {
            input: {
                main: resolve(__dirname, 'static/index.html'),
                projects: resolve(__dirname, 'static/projects.html'),
                contact: resolve(__dirname, 'static/contact.html'),
            },
        },
    },
});
