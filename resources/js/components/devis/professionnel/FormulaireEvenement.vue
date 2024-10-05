<template>
    <section class="flex flex-col items-center justify-center mx-auto bg-color-dark w-3/4 p-8 my-12 rounded-3xl">
      <h1 class="title_base">Information sur l'évènement</h1>
  
      <form class="grid grid-cols-1 md:grid-cols-2 gap-6 w-full mt-4" @submit.prevent="submitForm">
        <!-- Première colonne -->
        <div class="w-full lg:w-5/6 mx-auto">
          <label for="eventLocation" class="p_white">Lieu de l'événement</label>
          <input type="text" id="eventLocation" v-model="form.eventLocation" class="mt-1 w-full rounded-md shadow-sm">
        </div>
    
        <div class="w-full lg:w-5/6 mx-auto">
          <label for="eventDate" class="p_white">Date de l'événement</label>
          <input type="date" id="eventDate" v-model="form.eventDate" class="mt-1 w-full rounded-md shadow-sm">
        </div>
    
        <!-- Deuxième ligne -->
        <div class="w-full lg:w-5/6 mx-auto">
          <label for="address" class="p_white">Adresse</label>
          <input type="text" id="address" v-model="form.address" class="mt-1 w-full rounded-md shadow-sm">
        </div>
    
        <div class="w-full lg:w-5/6 mx-auto grid grid-cols-3 gap-4">
          <div class="col-span-2">
            <label for="city" class="p_white">Ville</label>
            <input type="text" id="city" v-model="form.city" class="mt-1 w-full rounded-md shadow-sm">
          </div>
          <div>
            <label for="postalCode" class="p_white whitespace-nowrap">Code Postal</label>
            <input type="text" id="postalCode" v-model="form.postalCode" class="mt-1 w-full rounded-md shadow-sm">
          </div>
        </div>
    
        <div class="w-full lg:w-5/6 mx-auto">
          <label for="guestsNumber" class="p_white">Nombre d'invités</label>
          <input type="number" id="guestsNumber" v-model="form.guestsNumber" class="mt-1 w-full rounded-md shadow-sm">
        </div>
    
        <!-- Quatrième ligne -->
        <div class="w-full lg:w-5/6 mx-auto">
          <label for="eventType" class="p_white">Type d'événement</label>
          <input type="text" id="eventType" v-model="form.eventType" class="mt-1 w-full rounded-md shadow-sm">
        </div>
    
        <div class="w-full lg:w-5/6 mx-auto">
          <label for="startTime" class="p_white">Heure de début</label>
          <input type="time" id="startTime" v-model="form.startTime" class="mt-1 w-full rounded-md shadow-sm">
        </div>
    
        <!-- Cinquième ligne -->
        <div class="w-full lg:w-5/6 mx-auto">
          <label for="endTime" class="p_white">Heure de fin</label>
          <input type="time" id="endTime" v-model="form.endTime" class="mt-1 w-full rounded-md shadow-sm">
        </div>
    
        <hr class="w-full border-t-2 border-white md:col-span-2">
  
        <!-- Bouton de soumission -->
        <div class="md:col-span-2 flex justify-between mt-6">
          <button @click="$emit('goToPrevious')" type="button" class="button_base">
            < Retour
          </button>
  
          <button type="submit" class="button_base">
            Continuer >
          </button>
        </div>
      </form>
    </section>
  </template>
  
  <script setup>
  import { ref } from 'vue';
  import { defineEmits } from 'vue';
  
  const emit = defineEmits(['goToNext', 'goToPrevious']);
  
  // Définir un objet local pour stocker les détails de l'événement
  const form = ref({
    eventLocation: '',
    eventDate: '',
    address: '',
    city: '',
    postalCode: '',
    guestsNumber: '',
    eventType: '',
    startTime: '',
    endTime: ''
  });

const submitForm = () => {
  emit('goToNext', form.value); // Envoyer les données au parent
};
  
</script>
  