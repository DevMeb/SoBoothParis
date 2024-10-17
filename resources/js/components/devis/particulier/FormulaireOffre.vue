<template>
    <div class="bg-color-dark min-h-screen flex flex-col items-center justify-center px-4 py-8">
      <!-- Titre avec fond rouge -->
      <div class="w-full bg-red-600 text-white text-center py-2">
        <h1 class="text-xl font-bold uppercase">Offre Limitée</h1>
      </div>
  
      <div class="flex flex-col md:flex-row mt-6 gap-8 items-center justify-center">
        <!-- Image de la nouvelle borne à proposer -->
        <div>
          <img :src="asset(proposedBorne.pcImage)" :alt="proposedBorne.name" class="rounded-xl w-80 md:w-96" />
        </div>
  
        <!-- Informations et boutons -->
        <div class="flex flex-col items-start">
          <!-- Prix réduit et initial -->
          <div class="text-white text-3xl font-bold mb-2">
            <span class="line-through text-red-500 mr-2">{{ selectedFormule.price }}€</span>
            <span>{{ selectedFormule.discountPrice }}€</span>
          </div>
  
          <!-- Texte avec description de la formule -->
          <p class="text-white mb-4 text-left">
            Ajoutez le {{ proposedBorne.name }} pendant <strong>{{ selectedFormule.duree }} heures</strong> et surprenez vos invités !
          </p>
  
          <!-- Boutons -->
          <div class="flex flex-col md:flex-row gap-4">
            <!-- Bouton Ajouter au panier -->
            <button 
              class="bg-color-blue-sky text-white py-2 px-6 rounded-md text-xl font-bold" 
              @click="addToCart"
            >
              Ajouter au panier
            </button>
  
            <!-- Bouton Passer -->
            <button class="text-white py-2 px-6 rounded-md text-xl" @click="skip">
              Passer
            </button>
          </div>
        </div>
      </div>
    </div>
  </template>
  
  <script setup>
  import { ref, computed } from 'vue';
  
  const props = defineProps({
    cart: Object  // Le cart complet avec la borne initialement sélectionnée et la formule
  });
  
  // Indicateur de proposition pour suivre la séquence des propositions de bornes
  const borneStep = ref(0);  // borneStep 0 : première proposition, borneStep 1 : deuxième proposition
  
  // Proposer une nouvelle borne en fonction de la borne initiale et de l'étape actuelle
  const proposedBorne = computed(() => {
    if (props.cart.borne.name === 'Photobooth' || props.cart.borne.name === 'Miroir Magique') {
      // Si la borne initiale est Photobooth ou Miroir Magique, on propose le 360 Vidéobooth
      return {
        name: '360 Vidéobooth',
        pcImage: 'images/devis/offres/360video/pc/1.png',
        formules: [
          { name: "Formule Essential", duree: 3, price: 369, discountPrice: 229 },
          { name: "Formule Golden", duree: 4, price: 449, discountPrice: 249 },
          { name: "Formule Prestique", duree: 5, price: 499, discountPrice: 299 }
        ]
      };
    } else if (props.cart.borne.name === '360 Vidéobooth') {
      // Si la borne initiale est 360 Vidéobooth, proposer d'abord Miroir Magique, puis Photobooth
      if (borneStep.value === 0) {
        return {
          name: 'Miroir Magique',
          pcImage: 'images/devis/offres/miroir/pc/1.png',
          formules: [
            { name: "Formule Essential", duree: 3, price: 499, discountPrice: 449 },
            { name: "Formule Golden", duree: 4, price: 549, discountPrice: 499 },
            { name: "Formule Prestique", duree: 5, price: 599, discountPrice: 549 }
          ]
        };
      } else {
        return {
          name: 'Photobooth',
          pcImage: 'images/devis/offres/photobooth/pc/1.png',
          formules: [
            { name: "Formule Essential", duree: 3, price: 369, discountPrice: 229 },
            { name: "Formule Golden", duree: 4, price: 449, discountPrice: 249 },
            { name: "Formule Prestique", duree: 5, price: 499, discountPrice: 299 }
          ]
        };
      }
    }
  });
  
  // Sélectionner automatiquement la formule qui correspond à la durée de la formule dans le cart
  const selectedFormule = computed(() => {
    const duree = props.cart.formule.duree;  // Durée de la formule sélectionnée pour la première borne
    return proposedBorne.value.formules.find(f => f.duree === duree);
  });
  
  // Fonction pour ajouter la borne avec la formule et le prix réduit au panier
  const addToCart = () => {
    const borneData = {
      name: proposedBorne.value.name,
      price: selectedFormule.value.discountPrice,
      formula: `${selectedFormule.value.duree} heures`
    };
    
    // Logique pour ajouter la borne au panier
    console.log('Nouvelle borne ajoutée au panier :', borneData);
    goToNextStep();
  };
  
  // Fonction pour passer à l'étape suivante ou à la prochaine borne proposée
  const skip = () => {
    if (props.cart.borne.name === '360 Vidéobooth' && borneStep.value === 0) {
      // Si l'utilisateur a passé la première proposition (Miroir Magique), on passe à la suivante (Photobooth)
      borneStep.value++;
    } else {
      // Sinon, on passe à l'étape suivante (par exemple le formulaire de contact)
      goToNextStep();
    }
  };
  
  // Fonction pour gérer la navigation vers l'étape suivante
  const goToNextStep = () => {
    // Logique pour changer de composant ou afficher l'étape suivante
    console.log('Passer à l\'étape suivante');
  };
  
  // Fonction pour simuler asset()
  const asset = (path) => {
    const baseUrl = window.location.origin;
    return `${baseUrl}/${path}`;
  };
  </script>

  