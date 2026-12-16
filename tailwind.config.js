import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

/**
 * Warna & font dikendalikan lewat CSS variables (diisi dari Pengaturan Tampilan di admin),
 * sehingga perubahan dari admin langsung berlaku tanpa build ulang.
 */
const withVar = (name) => `rgb(var(${name}) / <alpha-value>)`;

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
        './app/**/*.php',
    ],

    theme: {
        extend: {
            colors: {
                primary: {
                    DEFAULT: withVar('--c-primary'),
                    dark: withVar('--c-primary-dark'),
                    light: withVar('--c-primary-light'),
                },
                secondary: {
                    DEFAULT: withVar('--c-secondary'),
                    dark: withVar('--c-secondary-dark'),
                    light: withVar('--c-secondary-light'),
                },
                ink: '#0F172A',
                muted: '#64748B',
                cream: '#F8F7F3',
            },
            fontFamily: {
                sans: ['var(--font-body)', ...defaultTheme.fontFamily.sans],
                heading: ['var(--font-heading)', ...defaultTheme.fontFamily.sans],
            },
            boxShadow: {
                soft: '0 1px 2px rgb(15 23 42 / 0.04), 0 8px 24px -8px rgb(15 23 42 / 0.08)',
                lift: '0 2px 4px rgb(15 23 42 / 0.04), 0 20px 40px -12px rgb(15 23 42 / 0.16)',
            },
            maxWidth: {
                site: '78rem',
            },
        },
    },

    plugins: [forms, typography],
};
