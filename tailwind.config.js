import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import aspectRatio from '@tailwindcss/aspect-ratio';

/** @type {import('tailwindcss').Config} */
export default {
    // Bladeだけでなく、PHP/JS側に書かれたクラスもビルド対象にする
    content: [
        './resources/**/*.{html,js,ts,jsx,tsx,vue,php,blade.php}',
        './app/**/*.php',
        './routes/**/*.php',
        './storage/framework/views/*.php',
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
    ],

    // 動的に組み立てるクラスや、テンプレート検出漏れを防ぐ
    safelist: [
        {
            pattern: /^(w|h|min-w|min-h|max-w|max-h)-(0|px|0\\.5|1|1\\.5|2|2\\.5|3|3\\.5|4|5|6|7|8|9|10|11|12|14|16|20|24|28|32|36|40|44|48|52|56|60|64|72|80|最|full|screen|auto|fit|min|max)$/,
        },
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
