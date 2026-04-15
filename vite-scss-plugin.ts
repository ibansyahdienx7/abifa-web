/// <reference types="node" />
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';
import { compile } from 'sass';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const scssPath = path.resolve(__dirname, 'public/assets/scss/main.scss');
const outPath = path.resolve(__dirname, 'public/assets/css/main.min.css');

function compileScss(): void {
    try {
        const result = compile(scssPath, {
            style: 'compressed',
            loadPaths: [path.dirname(scssPath)],
        });
        const outDir = path.dirname(outPath);
        if (!fs.existsSync(outDir)) {
            fs.mkdirSync(outDir, { recursive: true });
        }
        fs.writeFileSync(outPath, result.css, 'utf8');
        console.log('[vite-scss] public/assets/css/main.min.css updated');
    } catch (e) {
        console.error('[vite-scss]', e);
    }
}

export function viteScssPlugin() {
    return {
        name: 'vite-scss-public',
        apply: 'build',
        buildStart() {
            if (fs.existsSync(scssPath)) {
                compileScss();
            }
        },
    };
}

export function viteScssDevPlugin() {
    return {
        name: 'vite-scss-public-watch',
        apply: 'serve',
        configureServer(server: { watcher: { add: (p: string) => void; on: (e: string, fn: (f: string) => void) => void } }) {
            compileScss();
            server.watcher.add(scssPath);
            server.watcher.on('change', (file) => {
                if (file === scssPath) compileScss();
            });
        },
    };
}
