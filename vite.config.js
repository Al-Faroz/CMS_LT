import { fileURLToPath } from 'node:url';
import { defineConfig } from 'vite';

const projectRoot = fileURLToPath(new URL('.', import.meta.url));

export default defineConfig({
    base: './',
    build: {
        outDir: 'public/assets/build',
        emptyOutDir: true,
        manifest: true,
        rollupOptions: {
            input: {
                app: fileURLToPath(new URL('./resources/js/app.js', import.meta.url)),
            },
        },
    },
    root: projectRoot,
});
