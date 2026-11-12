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
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                display: ['"Plus Jakarta Sans"', 'Inter', ...defaultTheme.fontFamily.sans],
                heading: ['"Plus Jakarta Sans"', 'Inter', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                midnight: {
                    DEFAULT: '#0B1F44',
                    50: '#F0F4FC',
                    100: '#D9E3F8',
                    800: '#112954',
                    900: '#0B1F44',
                    950: '#07152E',
                },
                royal: {
                    DEFAULT: '#2563EB',
                    50: '#EFF6FF',
                    100: '#DBEAFE',
                    200: '#BFDBFE',
                    500: '#3B82F6',
                    600: '#2563EB',
                    700: '#1D4ED8',
                    800: '#1E40AF',
                },
                'soft-blue': '#60A5FA',
                'cloud-white': '#F8FAFC',
                'pure-white': '#FFFFFF',
                'sage-green': {
                    DEFAULT: '#10B981',
                    50: '#ECFDF5',
                    100: '#D1FAE5',
                    600: '#059669',
                    700: '#047857',
                },
                'warning-amber': {
                    DEFAULT: '#F59E0B',
                    50: '#FFFBEB',
                    100: '#FEF3C7',
                    600: '#D97706',
                    700: '#B45309',
                },
                'coral-red': {
                    DEFAULT: '#EF4444',
                    50: '#FEF2F2',
                    100: '#FEE2E2',
                    600: '#DC2626',
                    700: '#B91C1C',
                },
                'slate-gray': {
                    DEFAULT: '#64748B',
                    50: '#F8FAFC',
                    100: '#F1F5F9',
                    200: '#E2E8F0',
                    400: '#94A3B8',
                    500: '#64748B',
                    600: '#475569',
                },
                'dark-text': '#1E293B',
            },
            boxShadow: {
                'card': '0 1px 3px 0 rgba(11, 31, 68, 0.05), 0 1px 2px 0 rgba(11, 31, 68, 0.03)',
                'card-hover': '0 4px 6px -1px rgba(11, 31, 68, 0.08), 0 2px 4px -1px rgba(11, 31, 68, 0.04)',
                'dropdown': '0 10px 15px -3px rgba(11, 31, 68, 0.1), 0 4px 6px -2px rgba(11, 31, 68, 0.05)',
            },
        },
    },

    plugins: [forms],
};
