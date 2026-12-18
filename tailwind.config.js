import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                bg: '#F6FAF7',
                surface: '#FFFFFF',
                ink: '#12221B',
                muted: '#4F6358',
                accent: '#0E7C5A',
                'accent-dark': '#0A4F3A',
                soft: '#DFF1E7',
                border: '#D9E6DE',
                placeholder: '#D5E8DC',
                'dark-card': '#1E3A2E',
                'dark-band': '#12221B',
            },
            maxWidth: {
                container: '1160px',
            },
        },
    },

    plugins: [forms],
};
