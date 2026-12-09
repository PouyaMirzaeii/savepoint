import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

// Colours are CSS variables (see resources/css/app.css) so the dark and light
// themes are two separately designed palettes, not an inversion of one.
const token = (name) => `rgb(var(--c-${name}) / <alpha-value>)`;

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',

    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],

    theme: {
        extend: {
            colors: {
                bg: token('bg'),
                surface: token('surface'),
                'surface-2': token('surface-2'),
                line: token('line'),
                ink: token('ink'),
                muted: token('muted'),
                accent: token('accent'),
                'accent-ink': token('accent-ink'),
                hot: token('hot'),
            },
            fontFamily: {
                sans: ['var(--font-body)', ...defaultTheme.fontFamily.sans],
                display: ['var(--font-display)', ...defaultTheme.fontFamily.sans],
            },
            boxShadow: {
                card: 'var(--shadow-card)',
                glow: '0 0 0 1px rgb(var(--c-accent) / .35), 0 8px 30px -8px rgb(var(--c-accent) / .45)',
            },
            keyframes: {
                'fade-up': {
                    '0%': { opacity: '0', transform: 'translateY(8px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
            },
            animation: {
                'fade-up': 'fade-up .5s ease-out both',
            },
        },
    },

    plugins: [forms],
};
