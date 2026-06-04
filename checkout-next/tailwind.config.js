/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    './app/**/*.{js,ts,jsx,tsx}',
    './components/**/*.{js,ts,jsx,tsx}',
  ],
  theme: {
    extend: {
      colors: {
        brand: {
          black: '#0A0A0A',
          surface: '#161616',
          graphite: '#242424',
          accent: '#C1121F',
          accentDark: '#7A0000',
          silver: '#C0C0C0',
          text: '#F5F5F5',
        },
      },
      boxShadow: {
        glow: '0 18px 40px rgba(0,0,0,0.24)',
      },
      borderRadius: {
        xl: '1.25rem',
      },
    },
  },
  plugins: [],
};
