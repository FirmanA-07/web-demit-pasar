import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/View/ComponentViews.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                goldenrod: {
                    DEFAULT: '#DBA63E', // Sesuai request kamu
                    light: '#F5E3B8',   // Disesuaikan agar serasi dengan DEFAULT baru
                    dark: '#A6771E',    // Disesuaikan agar lebih gelap untuk teks/border
                },
                parchment: {
                    DEFAULT: '#FAEFD9', // Sesuai request kamu
                    light: '#FFFBF2',   // Varian lebih terang untuk background kontainer
                    dark: '#EBDCB9',    // Varian lebih gelap untuk navbar/sidebar
                }
            }
        },
    },

    plugins: [forms],
};
