import { defineConfig } from 'vite';

export default defineConfig({
    // Laravelの実行時にViteサーバーやmanifestを参照しない。
    // CSSもJSから読み込み、固定名の静的ファイルとして出力する。
    build: {
        outDir: 'public/assets',
        emptyOutDir: false,
        manifest: false,
        cssCodeSplit: false,
        rollupOptions: {
            input: {
                app: 'resources/js/app.js',
            },
            output: {
                entryFileNames: 'site.js',
                chunkFileNames: 'chunks/[name].js',
                assetFileNames: (assetInfo) => {
                    if (assetInfo.name && assetInfo.name.endsWith('.css')) {
                        return 'site.css';
                    }
                    return 'assets/[name][extname]';
                },
            },
        },
    },
});
