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
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // WhatsApp/Evolution API inspired colors
                'whatsapp': {
                    50: '#f0f9f4',
                    100: '#dcf2e4',
                    200: '#bce5cc',
                    300: '#8dd3a8',
                    400: '#57ba7d',
                    500: '#25d366', // Main WhatsApp green
                    600: '#1da851',
                    700: '#1a8544',
                    800: '#1a6b3a',
                    900: '#175831',
                },
                'evolution': {
                    50: '#f8fafc',
                    100: '#f1f5f9',
                    200: '#e2e8f0',
                    300: '#cbd5e1',
                    400: '#94a3b8',
                    500: '#64748b',
                    600: '#475569',
                    700: '#334155',
                    800: '#1e293b', // Dark background
                    900: '#0f172a', // Darker background
                },
                'accent': {
                    50: '#fef7ee',
                    100: '#fdecd7',
                    200: '#fbd5ae',
                    300: '#f7b87a',
                    400: '#f39244',
                    500: '#f0741f',
                    600: '#e15a15',
                    700: '#ba4514',
                    800: '#943718',
                    900: '#782f16',
                }
            }
        },
    },

    plugins: [forms],
};
