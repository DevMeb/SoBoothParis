import "./bootstrap";

import { createApp } from "vue";
import { createPinia } from 'pinia'

const pinia = createPinia()
const app = createApp({});

import * as titlesComponents from './components/titles';
import * as textsComponents from './components/textes';
import * as devisComponents from './components/devis';


// Fonction pour enregistrer les composants globalement
const registerComponents = (components) => {
  Object.entries(components).forEach(([name, component]) => {
    app.component(name, component);
  });
};

registerComponents(titlesComponents);
registerComponents(textsComponents);
registerComponents(devisComponents);

import Navbar from "@/Navbar.vue";
import Footer from "@/Footer.vue";
import TableAdmin from "@/TableAdmin.vue"
import TableLocalité from "@/TableLocalité.vue"
import FormArticle from '@/FormArticle.vue'
import FormLocalité from '@/FormLocalité.vue'

import ErrorAlert from '@/ErrorAlert.vue'
import SuccessAlert from '@/SuccessAlert.vue'
import ConfirmationDialog from '@/ConfirmationDialog.vue'
import Login from '@/Login.vue'

import List from '@/List.vue'

import SelectImage from '@/SelectImage.vue'

import Avis from '@/Avis.vue'

import Faq from '@/Faq.vue'

app.component("navbar", Navbar);
app.component("footer-component", Footer);
app.component("table-admin", TableAdmin);
app.component("table-localité", TableLocalité);
app.component("form-article", FormArticle);
app.component("form-localité", FormLocalité);
app.component("error-alert", ErrorAlert);
app.component("success-alert", SuccessAlert);
app.component("confirmation-dialog", ConfirmationDialog);
app.component("login", Login);
app.component("list", List);
app.component("avis", Avis);
app.component("faq", Faq);
app.component("select-image", SelectImage);

app.use(pinia)
app.mount("#app");

/** Caroussel for locality **/


document.addEventListener("DOMContentLoaded", function() {

  /* Caroussel */
    const slides = document.querySelectorAll(".slide");
    const dotsContainer = document.querySelector(".dots");
  
    let currentSlide = 0;
  
    // Initialize dots
    slides.forEach((slide, index) => {
      const dot = document.createElement("span");
      dot.classList.add("dot");
      dot.addEventListener("click", () => {
        goToSlide(index);
      });
      dotsContainer.appendChild(dot);
    });
  
    const dots = document.querySelectorAll(".dot");
  
    // Initialize first slide
    slides[currentSlide]?.classList.add("active");
    dots[currentSlide]?.classList.add("active");
  
    // Function to go to a specific slide
    function goToSlide(n) {
      slides[currentSlide].classList.remove("active");
      dots[currentSlide].classList.remove("active");
      currentSlide = (n + slides.length) % slides.length;
      slides[currentSlide].classList.add("active");
      dots[currentSlide].classList.add("active");
    }
  
    // Event listeners for next and previous buttons
    document.querySelector(".prev")?.addEventListener("click", () => {
      goToSlide(currentSlide - 1);
    });
  
    document.querySelector(".next")?.addEventListener("click", () => {
      goToSlide(currentSlide + 1);
    });
  /* Caroussel */


    //Caroussel Accueil

    let carousel = document.getElementById('carousel');

    function prevVignette() {
        // Supprimer la classe hidden de la première vignette cachée et ajouter la classe hidden à la première vignette visible
        let firstHiddenVignette = document.querySelector('.vignette.hidden');
        let firstVisibleVignette = document.querySelector('.vignette:not(.hidden)');

        if (firstHiddenVignette && firstVisibleVignette) {
            firstHiddenVignette.classList.remove('hidden');
            firstVisibleVignette.classList.add('hidden');
            
            // Déplacer la vignette visible vers la fin
            carousel.appendChild(firstVisibleVignette);
        }
    }

    function nextVignette() {
        // Trouve la dernière vignette cachée et la première vignette visible
        const firstHiddenVignette = document.querySelector('.vignette.hidden');
        const visibleVignettes = document.querySelectorAll('.vignette:not(.hidden)');

        // Obtenir la dernière vignette visible
        const lastVisibleVignette = visibleVignettes[visibleVignettes.length - 1];

        if (firstHiddenVignette && lastVisibleVignette) {
            // Ajouter la classe hidden à la première vignette visible et enlever la classe hidden de la dernière vignette cachée
            lastVisibleVignette.classList.add('hidden');
            firstHiddenVignette.classList.remove('hidden');

            // Déplacer la vignette cachée vers le début
            carousel.prepend(firstHiddenVignette);
        }
    }

    // Ajouter les écouteurs d'événements pour les flèches
    document.querySelector('.fleche-gauche')?.addEventListener('click', nextVignette);
    document.querySelector('.fleche-droite')?.addEventListener('click', prevVignette);

    //Circles stats

    function updateProgressCircles() {
      const circles = document.querySelectorAll('.progress-circle');
      circles.forEach(circle => {
          const percentage = circle.getAttribute('data-percentage');
          const radius = circle.r.baseVal.value;
          const circumference = 2 * Math.PI * radius;
  
          circle.style.strokeDasharray = `${circumference} ${circumference}`;
          circle.style.strokeDashoffset = `${circumference}`;
  
          const offset = circumference - (percentage / 100 * circumference);
          circle.style.strokeDashoffset = offset;
      });
  }
  
  updateProgressCircles();
  window.addEventListener('resize', updateProgressCircles);
});

document.addEventListener("DOMContentLoaded", () => {
  console.log("Script chargé");

  // Fonction pour animer un mot
  function animateText(target) {
      const letters = target.querySelectorAll(".letter");
      if (letters.length === 0) {
          console.error("Aucune lettre trouvée avec la classe 'letter'");
          return;
      }

      console.log(`Animation des lettres pour : ${target.id}`);
      letters.forEach((letter, index) => {
          setTimeout(() => {
              letter.style.opacity = 1;
              letter.style.transform = "translateY(0)";
          }, index * 100); // Delay between letters (100ms here)
      });
  }

  // Intersection Observer pour détecter la visibilité
  const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
          if (entry.isIntersecting) {
              console.log(`${entry.target.id} est visible`);
              setTimeout(() => {
                  animateText(entry.target);
              }, 500); // Délai de 0.5 seconde avant l'animation
              observer.unobserve(entry.target); // Stop observing after animation
          }
      });
  });

  // Ciblez tous les mots à animer
  const targets = document.querySelectorAll("#animated-text, #animated-varied");
  if (targets.length === 0) {
      console.error("Aucun élément cible trouvé pour l'animation");
      return;
  }

  targets.forEach((target) => observer.observe(target));
});

document.addEventListener('DOMContentLoaded', () => {
  const uploadOption = document.getElementById('upload-option');
  const selectOption = document.getElementById('select-option');
  const uploadSection = document.getElementById('upload-section');
  const selectSection = document.getElementById('select-section');

  if (uploadOption && selectOption && uploadSection && selectSection) {
      // Basculer vers le téléchargement
      uploadOption.addEventListener('click', () => {
          uploadSection.style.display = 'block';
          selectSection.style.display = 'none';
      });

      // Basculer vers la sélection
      selectOption.addEventListener('click', () => {
          uploadSection.style.display = 'none';
          selectSection.style.display = 'block';
      });
  }
});