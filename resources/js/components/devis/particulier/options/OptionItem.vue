<template>
    <div :class="[ 
        'flex flex-col gap-2 bg-white rounded-xl p-2 w-[300px] h-[150px] mx-auto',
        index % 2 === 0 ? 'md:mr-0' : 'md:ml-0' 
      ]"
    >
      <div class="flex items-center gap-2">
        <div class="flex-1 flex flex-col h-full">
          <h3 class="title_base text-black text-left text-sm">{{ option.name }}</h3>
          <p @click="openModal(option)" class="p_white text-black text-left text-xs cursor-pointer">
            {{ truncatedText(option.text) }}
            <span v-if="option.text.length > maxTextLength" class="text-color-blue-sky cursor-pointer">Lire plus</span>
          </p>
  
          <span v-if="isLimitedQuantityOption(option)" class="text-red-500 text-xs font-bold italic mt-2">Quantité Limitée</span>
        </div>
        <img :src="asset(option.imagePc)" :alt="option.name" class="rounded-xl h-full object-cover" />
      </div>
      <div class="flex items-center justify-between">
        <p class="p_white text-color-blue-sky text-xl">
          {{ getPackNameForOption(option) ? `${getPackNameForOption(option)}` : `${option.price}€` }}
        </p>
  
        <div v-if="isQuantityOption(option)" class="flex items-center">
          <button 
            @click="decrementOptionQuantity(option)" 
            class="bg-color-blue-sky text-white py-1 px-3 rounded-full border border-color-blue-sky hover:bg-white hover:text-color-blue-sky transition duration-200"
          >
            -
          </button>
          <span class="p_white text-black px-2">{{ getOptionQuantity(option) || 1 }}</span>
          <button 
            @click="incrementOptionQuantity(option)" 
            class="bg-color-blue-sky text-white py-1 px-3 rounded-full border border-color-blue-sky hover:bg-white hover:text-color-blue-sky transition duration-200"
          >
            +
          </button>
        </div>
  
        <button
          :class="[
            'text-xl py-0.5 px-8 rounded transition-all text-white font-bold',
            isOptionInCart(option) ? 'bg-color-green' : 'bg-color-blue-sky',
            getPackNameForOption(option) ? 'bg-color-green cursor-not-allowed' : 'bg-color-blue-sky'
          ]"
          :disabled="getPackNameForOption(option)"
          @click="toggleOption(option)"
        >
          {{ getPackNameForOption(option) || isOptionInCart(option) ? 'Ajoutée' : 'Ajouter' }}
        </button>
      </div>
    </div>

    <div v-if="showModal" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
        <div class="bg-white rounded-xl p-4 w-[300px] md:w-[600px] h-auto mx-auto flex flex-col gap-2">
          <div class="flex items-center gap-2">
            <div class="flex-1 flex flex-col">
              <h3 class="title_base text-black text-left text-sm">{{ selectedOptionModal.name }}</h3>
              <p class="p_white text-black text-left text-xs">
                {{ selectedOptionModal.text }}
              </p>
            </div>
            <img :src="asset(selectedOptionModal.imagePc)" :alt="selectedOptionModal.name" class="rounded-xl h-full object-cover" />
          </div>
          <div class="flex items-center justify-between mt-2">
            <p class="p_white text-color-blue-sky text-3xl">{{ selectedOptionModal.price }}€</p>
            <button @click="closeModal" class="button_base text-xl py-0.5 px-8 rounded">Fermer</button>
          </div>
        </div>
    </div>
</template>

<script setup>

import { ref } from 'vue'

import { useCartStore } from '@/devis/particulier/stores/cart'
import { storeToRefs } from 'pinia';

const cartStore = useCartStore()

const { 
  getCurrentBorne,
} = storeToRefs(cartStore)

const { 
  toggleOption,
  isOptionInCart,
  getPackNameForOption,
  incrementOptionQuantity,
  decrementOptionQuantity,
  getOptionQuantity
} = cartStore

const currentBorne = getCurrentBorne.value

const props = defineProps({
  option: Object,
  index: Number
});

// Événements pour transmettre des actions au parent
const emit = defineEmits(['toggleOption', 'incrementQuantity', 'decrementQuantity']);

// Fonction pour tronquer le texte
const maxTextLength = 85;
const truncatedText = (text) => {
  return text.length > maxTextLength ? text.substring(0, maxTextLength) + '...' : text;
};

// Vérifier si l'option est limitée
const isLimitedQuantityOption = (option) => {
  const limitedOptions = {
    'Photobooth': ['50 Magnet Photos', 'Kit Déguisement'],
    'Miroir Magique': ['50 Magnet Photos', 'Kit Déguisement'],
    '360 Vidéobooth': ['Cabine LED', 'Télévision Intégrée', 'Station de partage', 'Audiobooth']
  };
  return limitedOptions[currentBorne.name]?.includes(option.name) || false;
};

// Vérifier si l'option est une option de quantité (Horaire Supplémentaire, Temps d'inactivité)
const isQuantityOption = (option) => {
  return option.name === 'Horaire Supplémentaire' || option.name === 'Temps d\'inactivité';
};

const showModal = ref(false);
const selectedOptionModal = ref({});

// Ouvrir la modal avec l'option sélectionnée
const openModal = (option) => {
  selectedOptionModal.value = option;
  showModal.value = true;
};

const closeModal = () => {
  showModal.value = false;
};

// Fonction pour obtenir l'asset d'une image
const asset = (path) => {
  const baseUrl = window.location.origin;
  return `${baseUrl}/${path}`;
};
</script>