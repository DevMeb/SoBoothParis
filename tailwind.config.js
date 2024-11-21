/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      screens: {
        'nav-dropdown': '890px',
        'xs': '375px',
        'md': '768px',
        'lg': '1440px'
      },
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
        'color-white': '#f2f2f2',
        'color-green': '#56cf22',
      },
      fontSize: {
        'title_mobile': '26.6666px',
        'title_tablet': '33.3333px',
        'xs_mobile': '13.3333px',
        'title_pc': '40px',
        'big_tablet': '66.667px',
        'big_pc': '53.333px',
        'mid_tablet': '22.667px',
        'p_tablet': '18.667px',
        'p_pc': '21.333px',
        'icone_tablet': '22.6672px'
      },
      gap: {
        'xs': '10px',
        'pc_xs': '15px',
        'sm': '30px',
        'base': '40px',
        'pc': '45px',
        'pc_lg': '55px',
        'lg': '70px',
        'xl': '100px',
      },
      padding: {
        'sm': '25px',
        'md': '50px',
        'lg': '120px',
        'section_mobile': '70px',
        'section_tablet': '80px',
        'section_pc': '100px'
      },
      margin: {
        'sm': '70px',
      },
      boxShadow: {
        'multi-color': '-12px 7px 25px 1px #4a31d3, 0px 16px 16px 0px #f2371f, 0px 0px 10px 3px #ee46d3',
      },
    },
  },
  plugins: [
    require('@tailwindcss/aspect-ratio'),
    require('@tailwindcss/forms')
  ],
}

