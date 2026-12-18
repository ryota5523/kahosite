import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import aspectRatio from '@tailwindcss/aspect-ratio';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.php',
        './resources/**/*.{html,js,ts,jsx,tsx,vue}',
        './app/**/*.php',
        './routes/**/*.php',
        './storage/framework/views/*.php',
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
    ],
    // 動的クラス・検出漏れ対策。まず基本ユーティリティを確実に出力する。
    safelist: [
        'w-10', 'h-10', 'w-12', 'h-12', 'w-16', 'h-16',
        'w-20', 'h-20', 'w-24', 'h-24', 'w-32', 'h-32',
        'w-full', 'h-full', 'w-screen', 'h-screen',
        'min-w-0', 'min-h-0', 'max-w-full', 'max-h-full',
        'flex', 'inline-flex', 'grid', 'hidden', 'block',
        'items-center', 'justify-center', 'gap-1', 'gap-2',
        'p-1', 'p-2', 'p-4', 'm-1', 'm-2', 'm-4',
        'rounded', 'rounded-md', 'rounded-lg',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
                Marcellus: ['Marcellus', 'sans-serif'],
                Lobster: ['Lobster', 'sans-serif'],
                Zen: ['Zen Antique Soft', 'serif'],
                Noto: ['Noto Serif JP', 'serif']
            },
        },
    },
    plugins: [forms, aspectRatio],
};
