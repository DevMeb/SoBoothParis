<template>
    <div class="bg-white border-solid border-4 border-color-blue-sky rounded-md text-center p-4">
      <h3 class="title_base text-xl mb-4">Détails de la commande</h3>
  
      <!-- Date -->
      <p class="p_white text-base text-black text-left">Date : {{ formattedEventDate }} </p>
  
      <!-- Boucle pour afficher les détails de chaque borne dans le cart -->
      <div v-for="(borneCart, cartIndex) in cart" :key="cartIndex" class="flex flex-col mb-4">
        <hr class="w-full border-solid border-1.5 border-color-blue-sky my-2" />
  
        <!-- Borne sélectionnée et formule avec le prix aligné à droite -->
        <div class="flex justify-between items-center mb-2 gap-1">
          <p class="p_white text-base text-black text-left font-bold">
            {{ borneCart.borne.name }} - {{ borneCart.formule.name }} ({{ borneCart.formule.duree }} heures)
          </p>
          <p class="p_white text-base text-black font-bold">{{ borneCart.formule.price }} €</p>
        </div>
  
        <hr class="w-full border-solid border-1.5 border-color-blue-sky my-2" />
  
        <!-- Packs pour la borne courante -->
        <p class="p_white text-base text-black text-left mb-2 text-color-blue-sky">Packs</p>
        <div v-if="borneCart.packs.length" v-for="(pack, packIndex) in borneCart.packs" :key="packIndex" class="flex flex-col justify-center mb-2">
          <div class="flex justify-between items-center mb-1">
            <div class="flex justify-center items-center gap-1">
              <button @click="togglePackOptions(borneCart.borne.name, packIndex)" class="cursor-pointer">
                <span v-if="pack.isOpen">➖</span>
                <span v-else>➕</span>
              </button>
              <p class="p_white text-base text-black">{{ pack.name }}</p>
              <button v-if="!disableAddOrRemoveItems" @click="removePackFromBorne(borneCart.borne.name, pack)" class="text-black font-bold cursor-pointer text-center">x</button>
            </div>
            <div class="flex items-center gap-2">
              <p class="p_white text-base text-black">{{ pack.price }} €</p>
            </div>
          </div>
  
          <ul v-if="pack.isOpen" class="pl-4 p_white text-base text-black pl-9 text-left list-disc list-inside">
            <li v-for="(option, i) in pack.options" :key="i">{{ option }}</li>
          </ul>
        </div>
  
        <!-- Options pour la borne courante -->
        <p class="p_white text-base text-black text-left mb-2 text-color-blue-sky">Options</p>
        <div v-if="borneCart.options.length" v-for="(option, optionIndex) in borneCart.options" :key="optionIndex" class="flex justify-between items-center mb-1">
          <div class="flex items-center gap-2">
            <p class="p_white text-base text-black text-left">{{ option.name }} <span v-if="option.quantity && option.quantity > 1">x{{ option.quantity }}</span></p>
            <button v-if="!disableAddOrRemoveItems" @click="removeOption(borneCart.borne.name, option)" class="text-black font-bold cursor-pointer">x</button>
          </div>
          <p class="p_white text-base text-black">{{ option.price * (option.quantity || 1) }} €</p>
        </div>
      </div>
  
      <hr class="w-full border-solid border-1.5 border-color-blue-sky my-2" />
      <p class="p_white text-md text-black text-left text-color-blue-sky">Total : {{ totalPrice }} €</p>
    </div>
  </template>
  
  <script setup>
  import { useCartStore } from '@/devis/particulier/stores/cart';
  import { useFormDataParticulier } from '@/devis/particulier/stores/formData';
  import { storeToRefs } from 'pinia';

  const props = defineProps(['disableAddOrRemoveItems'])
  
  const cartStore = useCartStore();
  const { cart, calculTotalPrice } = storeToRefs(cartStore);
  const { togglePackOptions, removePackFromBorne, removeOption } = cartStore;
  
  // Calculer le prix total
  const totalPrice = calculTotalPrice;

  const formStore = useFormDataParticulier();

  const { formattedEventDate } = storeToRefs(formStore);
  
  </script>
  