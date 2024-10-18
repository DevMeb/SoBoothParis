import "./bootstrap";

import { createApp } from "vue";
import { createPinia } from 'pinia'

const pinia = createPinia()
const app = createApp({});

import * as imagesComponents from './components/images';
import * as titlesComponents from './components/titles';
import * as textsComponents from './components/textes';
import * as buttonsComponents from './components/buttons';
import * as cardsIcones from './components/cards';
import * as devisComponents from './components/devis';


// Fonction pour enregistrer les composants globalement
const registerComponents = (components) => {
  Object.entries(components).forEach(([name, component]) => {
    app.component(name, component);
  });
};

registerComponents(imagesComponents);
registerComponents(titlesComponents);
registerComponents(textsComponents);
registerComponents(buttonsComponents);
registerComponents(cardsIcones);
registerComponents(devisComponents);

import Navbar from "@/Navbar.vue";
import ImageHeader from "@/ImageHeader.vue";
import ContentSection from "@/ContentSection.vue";
import Footer from "@/Footer.vue";
import CardBornes from "@/CardBornes.vue"
import CardBornes2 from "@/CardBornes2.vue"
import TableAdmin from "@/TableAdmin.vue"
import TableLocalité from "@/TableLocalité.vue"
import FormArticle from '@/FormArticle.vue'
import FormLocalité from '@/FormLocalité.vue'

import ErrorAlert from '@/ErrorAlert.vue'
import SidebarAdmin from '@/SidebarAdmin.vue'
import SuccessAlert from '@/SuccessAlert.vue'
import ConfirmationDialog from '@/ConfirmationDialog.vue'
import Login from '@/Login.vue'

import List from '@/List.vue'

import SelectImage from '@/SelectImage.vue'

import Avis from '@/Avis.vue'

import Faq from '@/Faq.vue'

app.component("navbar", Navbar);
app.component("image-header", ImageHeader);
app.component("content-section", ContentSection);
app.component("footer-component", Footer);
app.component("card-bornes", CardBornes);
app.component("card-bornes2", CardBornes2);
app.component("table-admin", TableAdmin);
app.component("table-localité", TableLocalité);
app.component("form-article", FormArticle);
app.component("form-localité", FormLocalité);
app.component("error-alert", ErrorAlert);
app.component("sidebar-admin", SidebarAdmin);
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