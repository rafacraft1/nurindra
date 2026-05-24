/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./app/Views/**/*.php",
  ],
  theme: {
    extend: {
      colors: {
        brand: '#d9f99d', // Warna aksen Lime
      }
    },
  },
  plugins: [],
}