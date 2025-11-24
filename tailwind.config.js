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
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // --- 1. COLORES PRINCIPALES (INSTITUCIONALES) ---
                principal: {
                    azul: '#2C5697',
                    amarillo: '#F8CD00',
                    negro: '#000000',
                },
                // --- 2. COLORES SECUNDARIOS (GRADIENTES/APOYO) ---
                secundario: {
                    indigo: '#372678',
                    fucsia: '#930452',
                    'naranja-oscuro': '#ec600c',
                    'lima-claro': '#ccc100',
                    'verde-agua': '#00a174',
                    'cian-brillante': '#0076b7',
                    morado: '#5b2884',
                    'rosa-vivo': '#ce0361',
                    'naranja-claro': '#f18700',
                    'verde-lima': '#8fba1d',
                    'teal-oscuro': '#008874',
                    ocre: '#c39300',
                    uva: '#75227f',
                    rojo: '#d20728',
                    'amarillo-intenso': '#fb9000',
                    'verde-hierba': '#50ac31',
                    turquesa: '#008ca4',
                    'gris-claro': '#c6c6c6',
                },
            },
        },
    },

    plugins: [forms],
};
