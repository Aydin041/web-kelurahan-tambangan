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
                bg: '#F7F9FC',
                surface: '#FFFFFF',
                ink: '#0F294A',
                muted: '#4A5D75',
                accent: '#0F294A',
                'accent-dark': '#091A30',
                gold: '#D49A2A',
                'gold-soft': '#FDF4E1',
                soft: '#E8EEF5',
                border: '#DCE4EE',
                placeholder: '#E3EAF2',
                'dark-card': '#16355E',
                'dark-band': '#0B1F3A',
            },
            maxWidth: {
                container: '1160px',
            },
        },
    },

    plugins: [forms],
};
