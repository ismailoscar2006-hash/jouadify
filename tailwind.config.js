import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',

    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            colors: {
                safi: {
                    primary: '#0F172A',
                    secondary: '#1E293B',
                    accent: '#06B6D4',
                },
            },
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', 'Figtree', ...defaultTheme.fontFamily.sans],
            },
            boxShadow: {
                glow: '0 20px 60px -20px rgba(6, 182, 212, 0.35)',
                'glow-lg': '0 32px 80px -24px rgba(6, 182, 212, 0.28)',
            },
            backgroundImage: {
                'grid-faint':
                    "linear-gradient(to right, rgba(148,163,184,0.06) 1px, transparent 1px), linear-gradient(to bottom, rgba(148,163,184,0.06) 1px, transparent 1px)",
            },
        },
    },

    plugins: [forms],
};
