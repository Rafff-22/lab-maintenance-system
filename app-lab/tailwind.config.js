import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './app/Livewire/**/*.php',
        './app/Support/**/*.php',
    ],

    theme: {
        extend: {
            colors: {
                navy: {
                    50: '#EEF3FB',
                    100: '#DDE7F6',
                    200: '#BFD0ED',
                    300: '#93AEDF',
                    400: '#5F85CB',
                    500: '#3C63B4',
                    600: '#1E3A8A',
                    700: '#1A3277',
                    800: '#16295F',
                    900: '#0E1D42',
                    950: '#081227',
                },
                canvas: '#F3F4F6',
                ink: '#111827',
                line: '#E5E7EB',
                kritis: '#DC2626',
                progres: '#EA580C',
                selesai: '#16A34A',
            },
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
                mono: ['"IBM Plex Mono"', ...defaultTheme.fontFamily.mono],
            },
            boxShadow: {
                card: '0 1px 2px rgba(11,27,51,.04), 0 8px 24px -16px rgba(11,27,51,.18)',
                lift: '0 2px 4px rgba(11,27,51,.06), 0 18px 40px -24px rgba(11,27,51,.35)',
            },
            animation: {
                'fade-up': 'fadeUp .45s cubic-bezier(.2,.7,.3,1) both',
                'fade-in': 'fadeIn .3s ease-out both',
            },
            keyframes: {
                fadeUp: {
                    '0%': { opacity: '0', transform: 'translateY(8px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                fadeIn: {
                    '0%': { opacity: '0' },
                    '100%': { opacity: '1' },
                },
            },
        },
    },

    plugins: [forms],
};
