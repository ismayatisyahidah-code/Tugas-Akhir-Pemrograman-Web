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
                sans: ['Poppins', ...defaultTheme.fontFamily.sans],
                serif: ['Lora', ...defaultTheme.fontFamily.serif],
            },
            colors: {
                siar: {
                    navy: '#0F2740',
                    dongker: '#1E3F63',
                    baja: '#4F6F8F',
                    abubiru: '#A9BBCB',
                    latar: '#E4EBF1',
                    krem: '#F2DFC9',
                    putih: '#F7F3EC',
                    tan: '#6B5848',
                },
            },
        },
    },
    plugins: [forms],
};