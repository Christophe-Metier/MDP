import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
    ],

    theme: {
        extend: {
            colors: {
                mainbg: "#8E0539",
                maintxt: "#FFB9D3",
            },
            fontFamily: {
                title: ['WestWestCond'],
                subtitle: ['Rigidity'],
                text: ['Roboto']
            }
        }
    },

    plugins: [],
}
