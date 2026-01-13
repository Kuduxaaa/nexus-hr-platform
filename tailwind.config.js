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
                sans: ['"Plus Jakarta Sans"', 'Inter', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                brand: {
                    50: '#fff1eb',
                    100: '#ffe3d6',
                    200: '#ffc5ad',
                    300: '#ffa785',
                    400: '#ff7d4d',
                    500: '#fe5420', // MAIN
                    600: '#ed360b',
                    700: '#c52707',
                    800: '#9d220f',
                    900: '#7e1f10',
                    'sidebar': '#1e1e2d',       // Sidebar Background
                    'sidebar-hover': '#2b2b40', // Sidebar Hover Item
                },
            },
            boxShadow: {
                'card': '0 0 20px 0 rgba(76, 87, 125, 0.02)',
            }
        },
    },
    plugins: [
        require('@tailwindcss/forms'),
    ],
};