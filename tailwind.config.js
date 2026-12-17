import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

// Palet warna resmi Figma (Dominan #077A97)
const primaryPalette = {
    50: '#EDF6F8',  // Latar lembut untuk kotak ikon / highlight tipis
    100: '#D4EAEF', // Border halus
    200: '#A9D4DF',
    300: '#78B7C6', // Soft Teal resmi: garis aktif navbar di hero gelap, aksen footer, hover border
    400: '#3D9AB1',
    500: '#0A8AA9',
    600: '#077A97', // Brand Primary DOMINAN
    700: '#095E70', // Deep Anchor: hover Primary Button & ujung gradasi halus
    800: '#074B5A',
    900: '#053A46',
    950: '#03252E',
};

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
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
                mono: ['ui-monospace', 'SFMono-Regular', 'Menlo', 'Monaco', 'Consolas', 'monospace'],
            },
            borderRadius: {
                DEFAULT: '5px',
                sm: '5px',
                md: '5px',
                lg: '5px',
                xl: '5px',
                '2xl': '5px',
                '3xl': '5px',
                statement: '18px',
                full: '9999px',
                none: '0px',
            },
            colors: {
                primary: primaryPalette,
                gsc: {
                    ...primaryPalette,
                    red: '#DC2626',
                    navy: '#302a6c',
                    yellow: '#FBBF24',
                },
                teal: primaryPalette,
                emerald: primaryPalette,
                surface: {
                    alt: '#F1F6F7',
                    card: '#F8FAFC',
                },
            },
        },
    },

    plugins: [forms],
};
