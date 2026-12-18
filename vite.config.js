import { defineConfig } from 'vite';

export default defineConfig({
    // Laravelの実行時にViteサーバーやmanifestを参照しない。
    // ビルド済みファイルをpublic/assetsへ固定名で出力する。
    build: {
        outDir: 'public/assets',
        emptyOutDir: false,
        manifest: false,
        cssCodeSplit: false,
        rollupOptions: {
            input: {
                app: 'resources/js/app.js',
                styles: 'resources/css/app.css',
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
