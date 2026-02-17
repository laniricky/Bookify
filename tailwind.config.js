/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      colors: {
        primary: {
          50: '#fdf2f2',
          100: '#fde8e8',
          200: '#fbd0d0',
          300: '#f8a8a8',
          400: '#f37272',
          500: '#e94040',
          600: '#c53030',
          700: '#9b2c2c',
          800: '#800020', // Burgundy Base
          900: '#63171b',
          950: '#450a0a',
        },
        gold: {
          50: '#fffdf5',
          100: '#fdf7e2',
          200: '#f8eabb',
          300: '#f2d689',
          400: '#ecc05a',
          500: '#dfa430',
          600: '#c2851d', // Gold Base
          700: '#a36717',
          800: '#855118',
          900: '#6e4318',
          950: '#3f220a',
        },
      },
      fontFamily: {
        serif: ['Playfair Display', 'serif'],
        sans: ['Inter', 'sans-serif'],
      },
    },
  },
  plugins: [
    require('@tailwindcss/forms'),
  ],
}
