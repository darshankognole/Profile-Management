/** @type {import('tailwindcss').Config} */
module.exports = {
  // Every file that contains Tailwind class names. Add a folder here if you create one.
  content: [
    './*.php',
    './includes/**/*.php',
    './js/**/*.js',
  ],
  theme: {
    extend: {
      fontFamily: { sans: ['"IBM Plex Sans"', 'system-ui', 'sans-serif'] },
      colors: {
        brand: { 50: '#eef7f5', 100: '#d5ece7', 200: '#aed9cf', 500: '#1f8a77', 600: '#0f6b5c', 700: '#0c574b', 800: '#0a463d' },
        ink: '#0e1f1c',
        gold: '#d9a441',
        canvas: '#f5f4f0',
      },
    },
  },
  plugins: [],
};