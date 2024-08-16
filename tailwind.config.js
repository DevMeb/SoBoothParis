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
        'sf-pro': ['SF Pro', 'sans-serif'],
        'agrandir': ['Angrandir', 'sans-serif'],
        'hk-grotesk': ['HK Grotesk', 'sans-serif'],
      },
      colors: {
        'color-start': '#070b0e',
        'color-end': '#003b54',
        'color-blue-sky': '#00AC9F',
        'color-black': '#070b0e',
        'color-white': '#ffffff',
        'custom-blue': '#003B54',
        'color-start-rainbow': '#00C2FF',
        'color-end-rainbow': '#9C23DD',
        'color-dark': '#00283d',
        'color-blue-light': '#0085FC',
        'color-purple': '#AA2AAE',
      },
      backgroundPosition: {
        'custom-x': '52.5% center',
        'small-custom-x': '150px center'
      },
      scale: {
        '225': 'scale(2.25)',
      },
      borderRadius: {
        'button-tel': '0.75rem',
        '25': '25px',
        '30': '30px',
        '50': '50px',
        '60': '60px',
        'xl': '1.25rem', 
        'lg': '0.9375rem',
        'md': '0.5rem', 
      },
      scale: {
        '500': '5',
        '400': '4',
        '300': '3',
        '275': '2.75',
        '250': '2.5',
        '200': '2',
      },
      fontSize: {
        'title_mobile': '27px',
        'text-mobile': '16px',
      },
      spacing: {
        'xs_mobile': '10px',
        'xsm_mobile': '20px',
        'sm_mobile': '30px',
        'base_mobile': '40px',
        'md_mobile': '50px',
        'lg_mobile': '70px',
      }
    },
  },
  plugins: [
    require('@tailwindcss/aspect-ratio'),
    require('@tailwindcss/forms')
  ],
}

