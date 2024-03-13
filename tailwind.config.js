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
      },
      colors: {
        'color-start': '#070b0e',
        'color-end': '#003b54',
        'color-button': '#00AC9F',
        'custom-blue': '#003B54',
      },
    },
  },
  plugins: [
    require('@tailwindcss/aspect-ratio'),
    require('@tailwindcss/forms')
  ],
}

