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
                display: ['Syne', 'sans-serif'],
                body: ['DM Sans', 'sans-serif'],
                mono: ['DM Mono', 'monospace'],
            },
            colors: {
                surface: 'var(--color-surface)',
                card: 'var(--color-card)',
                border: 'var(--color-border)',
                brand: {
                    50:  'var(--color-brand-50)',
                    100: 'var(--color-brand-100)',
                    400: 'var(--color-brand-400)',
                    500: 'var(--color-brand-500)',
                    600: 'var(--color-brand-600)',
                    700: 'var(--color-brand-700)',
                    900: 'var(--color-brand-900)',
                },
                success: {
                    DEFAULT: 'var(--color-success)',
                    bg: 'var(--color-success-bg)',
                    border: 'var(--color-success-border)',
                    text: 'var(--color-success-text)',
                },
                error: {
                    DEFAULT: 'var(--color-error)',
                    bg: 'var(--color-error-bg)',
                    border: 'var(--color-error-border)',
                    text: 'var(--color-error-text)',
                },
                warning: {
                    DEFAULT: 'var(--color-warning)',
                    bg: 'var(--color-warning-bg)',
                    border: 'var(--color-warning-border)',
                    text: 'var(--color-warning-text)',
                },
            },
            spacing: {
                'token-xs': 'var(--space-xs)',
                'token-sm': 'var(--space-sm)',
                'token-md': 'var(--space-md)',
                'token-lg': 'var(--space-lg)',
                'token-xl': 'var(--space-xl)',
                'token-2xl': 'var(--space-2xl)',
                'token-3xl': 'var(--space-3xl)',
                'token-4xl': 'var(--space-4xl)',
                'token-5xl': 'var(--space-5xl)',
            },
            fontSize: {
                'token-xs': 'var(--text-xs)',
                'token-sm': 'var(--text-sm)',
                'token-base': 'var(--text-base)',
                'token-lg': 'var(--text-lg)',
                'token-xl': 'var(--text-xl)',
                'token-2xl': 'var(--text-2xl)',
                'token-3xl': 'var(--text-3xl)',
                'token-4xl': 'var(--text-4xl)',
                'token-5xl': 'var(--text-5xl)',
            },
            borderRadius: {
                'token-sm': 'var(--radius-sm)',
                'token-md': 'var(--radius-md)',
                'token-lg': 'var(--radius-lg)',
                'token-xl': 'var(--radius-xl)',
                'token-2xl': 'var(--radius-2xl)',
                'token-full': 'var(--radius-full)',
            },
            boxShadow: {
                'token-sm': 'var(--shadow-sm)',
                'token-md': 'var(--shadow-md)',
                'token-lg': 'var(--shadow-lg)',
                'token-xl': 'var(--shadow-xl)',
            },
            transitionDuration: {
                'token-fast': '150ms',
                'token-base': '250ms',
                'token-slow': '400ms',
            },
        },
    },

    plugins: [
        forms,
        require('daisyui'),
    ],

    daisyui: {
        themes: [
            {
                dark: {
                    'primary': '#f97316',
                    'primary-content': '#ffffff',
                    'secondary': '#fb923c',
                    'accent': '#06b6d4',
                    'neutral': '#1a1a1a',
                    'base-100': '#0f0f0f',
                    'base-200': '#1a1a1a',
                    'base-300': '#2a2a2a',
                    'base-content': '#ffffff',
                    'info': '#3b82f6',
                    'success': '#059669',
                    'warning': '#d97706',
                    'error': '#dc2626',
                    '--rounded-box': '1rem',
                    '--rounded-btn': '0.75rem',
                    '--rounded-badge': '9999px',
                    '--animation-btn': '0.25s',
                    '--animation-input': '0.2s',
                    '--btn-focus-scale': '0.98',
                    '--tab-radius': '0.5rem',
                },
            },
        ],
    },
};
