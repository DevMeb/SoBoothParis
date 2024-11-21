<template>
    <div class="bg-color-dark min-h-screen flex flex-col items-center justify-start py-8 gap-8 lg:gap-48">
      <!-- Titre avec fond rouge -->
      <div class="w-full bg-red-600 text-white text-center py-2">
        <h1 class="title_base text-white text-2xl font-bold">Offre Limitée</h1>
        <h1 class="title_base text-white text-2xl font-bold">Offre Limitée</h1>
      </div>
  
      <div class="flex flex-col lg:flex-row gap-20 items-center justify-center">
        <!-- Image de la nouvelle borne à proposer -->
        <div>
          <img :src="asset(proposedBorne.pcImage)" :alt="proposedBorne.name" class="rounded-xl w-80 md:w-96" />
        </div>
  
        <!-- Informations et boutons -->
        <div class="flex flex-col items-center w-5/6 lg:w-1/2 gap-12">
          <!-- Prix réduit et initial -->
          <div class="text-white text-5xl font-bold mb-2 flex w-full justify-evenly">
            <span class="line-through text-red-500 mr-2">{{ selectedFormule.price }}€</span>
            <span>{{ selectedFormule.discountPrice }}€</span>
          </div>
  
          <!-- Texte avec description de la formule -->
          <p class="p_white text-white mb-4 text-center text-2xl">
            Ajoutez le {{ proposedBorne.name }} pendant {{ selectedFormule.duree }} heures et surprenez vos invités !
          </p>
  
          <!-- Boutons -->
          <div class="flex flex-col gap-4 w-full">
          <div class="flex flex-col gap-4 w-full">
            <!-- Bouton Ajouter au panier -->
            <button 
              class="bg-color-blue-sky text-white py-1 px-6 rounded-xl text-xl font-bold border-solid border-black border-2" 
              class="bg-color-blue-sky text-white py-1 px-6 rounded-xl text-xl font-bold border-solid border-black border-2" 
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
  import { useCartStore } from '@/devis/particulier/stores/cart';
  import { storeToRefs } from 'pinia';

  const cartStore = useCartStore();

  const { 
    getCurrentBorne,
    getCurrentFormule
  } = storeToRefs(cartStore);

  const { 
    addBorne,
  } = cartStore;
  
  const currentBorne = getCurrentBorne.value
  const currentFormule = getCurrentFormule.value

  const emit = defineEmits(['goToNext', "goToOptions"])
  
  // Indicateur de proposition pour suivre la séquence des propositions de bornes
  const borneStep = ref(0);  // borneStep 0 : première proposition, borneStep 1 : deuxième proposition
  
  // Proposer une nouvelle borne en fonction de la borne courante et de l'étape actuelle
  // Proposer une nouvelle borne en fonction de la borne courante et de l'étape actuelle
  const proposedBorne = computed(() => {
    if (currentBorne.name === 'Photobooth' || currentBorne.name === 'Miroir Magique') {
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
    } else if (currentBorne.name === '360 Vidéobooth') {
        // Si la borne initiale est 360 Vidéobooth, proposer d'abord Miroir Magique, puis Photobooth
        if (borneStep.value === 0) {
          return {
            name: 'Miroir Magique',
            pcImage: 'images/devis/offres/miroir/pc/1.png',
            formules: [
              { name: "Formule Essential", duree: 3, price: 499, discountPrice: 329 },
              { name: "Formule Golden", duree: 4, price: 549, discountPrice: 349 },
              { name: "Formule Prestique", duree: 5, price: 599, discountPrice: 399 }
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
    const duree = currentFormule.duree;  // Durée de la formule sélectionnée pour la première borne
    return proposedBorne.value.formules.find(f => f.duree === duree);
  });
  
  // Fonction pour ajouter la borne avec la formule et le prix réduit au panier
  
  
  const addToCart = () => {
    // Vérifier si la borne proposée a un prix réduit (discount)
    const formuleToAdd = {
        ...selectedFormule.value,
        price: selectedFormule.value.discountPrice ? selectedFormule.value.discountPrice : selectedFormule.value.price // Utiliser le prix réduit si applicable
    };

    addBorne({
        borne: proposedBorne.value,
        formule: formuleToAdd,
        options: [],
        packs: []
    });
    // Émettre l'événement avec la nouvelle borne offerte et son prix réduit si applicable
    emit('goToOptions'); 
};
  
  // Fonction pour passer à l'étape suivante ou à la prochaine borne proposée
  const skip = () => {
    if (currentBorne.name === 'Photobooth' || currentBorne.name === 'Miroir Magique') {
      emit('goToNext')
    } else if (currentBorne.name === '360 Vidéobooth') {
      if (borneStep.value === 0) {
        borneStep.value++;
        } else {
          emit('goToNext')
        }
    }
  };
  
  // Fonction pour simuler asset()
  const asset = (path) => {
    const baseUrl = window.location.origin;
    return `${baseUrl}/${path}`;
  };
  </script>

  