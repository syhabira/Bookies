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
            colors: {
                eggshell: '#DFCAB5',
                mint: {
                    DEFAULT: '#C6A676',
                    50: '#F8F1E6',
                    100: '#F2E4D1',
                    200: '#E6D1B3',
                    300: '#DABF95',
                    400: '#CEAC77',
                    500: '#C19959',
                    600: '#A77F42',
                    700: '#846132',
                    800: '#604522',
                    900: '#3C2B17',
                },
                forest: '#7C5F45',
                dusk: '#3E2F2E',
                sand: '#E8D7C1',
                rose: {
                    50: '#FBE8E6',
                    100: '#F6D0CD',
                    200: '#ECA09B',
                    300: '#E1716A',
                    400: '#D7423A',
                    500: '#AC342C',
                    600: '#8A271F',
                    700: '#691A15',
                    800: '#47100D',
                    900: '#260705',
                },
            },
            fontFamily: {
                sans: ['"Poppins"', ...defaultTheme.fontFamily.sans],
                display: ['"Poppins"', ...defaultTheme.fontFamily.sans],
            },
            boxShadow: {
                panel: '0 30px 80px -40px rgba(124, 95, 69, 0.4)',
            },
            borderRadius: {
                brand: '1.75rem',
            },
        },
    },

    plugins: [forms],
};
