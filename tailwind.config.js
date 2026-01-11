import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import daisyui from 'daisyui';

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
                brand: "#4f46e5",
                primary: "#1a57db",
                secondary: "#0ea4e9",
                accent: "#10b981",
                dark: "#000e0c",
            },
            spacing: {
                13: "3.25rem",
            },
        },
    },


    plugins: [forms, daisyui],
};
