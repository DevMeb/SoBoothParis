/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      fontFamily: {
        'coolvetica': ['Coolvetica', 'sans-serif'],
        'raleway': ['Raleway', 'sans-serif'],
        'arimo': ['Arimo', 'sans-serif'],
        'catamaran': ['Catamaran', 'sans-serif'],
        'league-spartan': ['League Spartan', 'sans-serif'],
        'canva-sans': ['Canva Sans', 'sans-serif'],
        'anton': ['Anton', 'sans-serif'],
        'sf-pro-display': ['SF Pro Display', 'sans-serif'],
        'agrandir': ['Angrandir', 'sans-serif'],
        'hk-grotesk': ['HK Grotesk', 'sans-serif'],
      },
      colors: {
        'color-start': '#070b0e',
        'color-end': '#003b54',
        'color-button': '#00AC9F',
        'custom-blue': '#003B54',
        'color-start-button': '#00C2FF',
        'color-end-button': '#9C23DD'
      },
      backgroundPosition: {
        'custom-x': '52.5% center',
        'small-custom-x': '150px center'
      },
      scale: {
        '225': 'scale(2.25)',
      },
    },
  },
  plugins: [
    require('@tailwindcss/aspect-ratio'),
    require('@tailwindcss/forms')
  ],
}

