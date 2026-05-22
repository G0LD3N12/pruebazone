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
                oz: {
                    bg: '#0B0F14',
                    surface: '#141A22',
                    'surface-2': '#1B232D',
                    border: '#26303C',
                    'ink-50': '#F5F7FA',
                    'ink-300': '#9AA7B6',
                    'ink-500': '#64748B',
                    'gold-400': '#F5C24B',
                    'amber-500': '#F59E0B',
                    'green-500': '#22C55E',
                    'red-500': '#EF4444',
                    'blue-400': '#60A5FA',
                },
            },
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                mono: ['"JetBrains Mono"', ...defaultTheme.fontFamily.mono],
                display: ['"Bebas Neue"', ...defaultTheme.fontFamily.sans],
            },
            keyframes: {
                'pulse-dot': {
                    '0%, 100%': { opacity: '1', transform: 'scale(1)' },
                    '50%': { opacity: '0.6', transform: 'scale(1.2)' },
                },
                'fade-in-up': {
                    '0%': { opacity: '0', transform: 'translateY(12px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                'shimmer': {
                    '0%': { backgroundPosition: '-200% 0' },
                    '100%': { backgroundPosition: '200% 0' },
                },
            },
            animation: {
                'pulse-dot': 'pulse-dot 2s ease-in-out infinite',
                'fade-in-up': 'fade-in-up 300ms cubic-bezier(0.4, 0, 0.2, 1)',
                'shimmer': 'shimmer 2s linear infinite',
            },
            transitionTimingFunction: {
                'oz': 'cubic-bezier(0.4, 0, 0.2, 1)',
            },
            transitionDuration: {
                '250': '250ms',
            },
        },
    },

    plugins: [forms],
};
