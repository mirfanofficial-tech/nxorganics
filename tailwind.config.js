import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                primary: '#8754EC',
                secondary: '#F6B51E',
                success: '#70C748',
                info: '#38Bdf8',
                warning: '#F59E0B',
                error: '#EF4444',
                'primary-100': '#F0F4FF',
                'primary-200': '#E4D8F5',
                'primary-300': '#D8CCEB',
                'success-100': '#DCFCE7',
                'success-200': '#BBF7D0',
                'success-300': '#86EFAC',
                'warning-100': '#FFFBEB',
                'warning-200': '#FEF3C7',
                'warning-300': '#FCD34D',
                'info-100': '#E0F2FE',
                'info-200': '#BAE6FD',
                'info-300': '#7FCDFF',
            },
        },
    },
    plugins: [],
};
