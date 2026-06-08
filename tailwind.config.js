import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.vue',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', 'Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                mayak: {
                    cyan: '#00B4D8',
                    dark: '#0F172A',
                    purple: '#7B3FE4',
                    light: '#22D3EE',
                    sky: '#E0F2FE',
                    indigo: '#4F46E5',
                },
            },
        },
    },

    plugins: [forms],
};
