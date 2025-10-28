/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [
      "./resources/**/*.blade.php",
      "./resources/**/*.js",
      "./resources/**/*.vue",
    ],
    theme: {
      extend: {
        colors: {
          primary: {
            DEFAULT: '#0d6efd',
            light: '#3d8bfd',
            dark: '#0b5ed7',
          },
          secondary: {
            DEFAULT: '#6c757d',
            light: '#8e9a9f',
            dark: '#5a6268',
          },
          success: {
            DEFAULT: '#198754',
            light: '#20c997',
            dark: '#146c43',
          },
          danger: {
            DEFAULT: '#dc3545',
            light: '#e4606d',
            dark: '#bb2d3b',
          },
          warning: {
            DEFAULT: '#ffc107',
            light: '#ffca2c',
            dark: '#d39e00',
          },
          info: {
            DEFAULT: '#0dcaf0',
            light: '#3dd5f3',
            dark: '#0aa2c0',
          },
          light: {
            DEFAULT: '#f8f9fa',
            dark: '#e9ecef',
          },
          dark: {
            DEFAULT: '#212529',
            light: '#343a40',
          },
        },
        fontFamily: {
          sans: ['Nunito', 'sans-serif'],
        },
      },
    },
    plugins: [],
  }