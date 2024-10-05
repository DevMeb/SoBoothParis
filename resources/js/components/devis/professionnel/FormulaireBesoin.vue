<template>
    <section class="flex flex-col items-center justify-center mx-auto bg-color-dark w-3/4 p-8 my-12 rounded-3xl">
      <h1 class="title_base">Quels sont vos besoins pour cet événement ? Dites-nous tout !</h1>
  
      <form class="grid grid-cols-1 md:grid-cols-2 gap-6 w-full mt-4" @submit.prevent="submitForm">
        <!-- Prestation souhaitée (select) -->
        <div class="w-full lg:w-5/6 mx-auto">
          <label for="service" class="p_white">Prestation souhaitée</label>
          <select id="service" v-model="formData.service" class="mt-1 w-full rounded-md shadow-sm">
            <option value="" disabled selected>Choisissez une prestation</option>
            <option value="Photobooth">Photobooth</option>
            <option value="Vidéobooth">Vidéobooth</option>
            <option value="Studio mobile">Studio mobile</option>
          </select>
        </div>
  
        <!-- Objectif de l'animation (select) -->
        <div class="w-full lg:w-5/6 mx-auto">
          <label for="objective" class="p_white">Objectif de l'animation</label>
          <select id="objective" v-model="formData.objective" class="mt-1 w-full rounded-md shadow-sm">
            <option value="" disabled selected>Choisissez un objectif</option>
            <option value="Divertissement">Divertissement</option>
            <option value="Communication">Communication</option>
            <option value="Promotion">Promotion</option>
          </select>
        </div>
  
        <!-- Budget -->
        <div class="w-full lg:w-5/6 mx-auto">
          <label for="budget" class="p_white">Budget</label>
          <input type="number" v-model="formData.budget" id="budget" class="mt-1 w-full rounded-md shadow-sm">
        </div>
  
        <!-- Format souhaité (select) -->
        <div class="w-full lg:w-5/6 mx-auto">
          <label for="format" class="p_white">Format souhaité</label>
          <select id="format" v-model="formData.format" class="mt-1 w-full rounded-md shadow-sm">
            <option value="" disabled selected>Choisissez un format</option>
            <option value="Photos imprimées">Photos imprimées</option>
            <option value="Photos numériques">Photos numériques</option>
            <option value="Vidéos">Vidéos</option>
          </select>
        </div>
  
        <!-- Demande particulière (textarea) -->
        <div class="w-full lg:px-8 mx-auto md:col-span-2">
          <label for="specialRequest" class="p_white">Demande particulière</label>
          <textarea id="specialRequest" v-model="formData.specialRequest" rows="5" class="mt-1 w-full rounded-md shadow-sm"></textarea>
        </div>
  
        <hr class="w-full border-t-2 border-white md:col-span-2">
  
        <!-- Bouton de soumission -->
        <div class="md:col-span-2 flex justify-between mt-6">
          <button @click="$emit('goToPrevious')" type="button" class="button_base">
            < Retour
          </button>
  
          <button type="submit" class="button_base">
            Envoyer >
          </button>
        </div>
      </form>
    </section>
  </template>
  
  <script setup>
  import { ref } from 'vue';
  import { defineEmits } from 'vue';
  
  // Événements émis par le composant
  const emit = defineEmits(["goToPrevious", "goToNext"]);
  
  // Objet local pour stocker les données du formulaire
  const formData = ref({
    service: '',
    objective: '',
    budget: '',
    format: '',
    specialRequest: ''
  });
  
  // Fonction pour soumettre le formulaire et envoyer les données au parent
  const submitForm = () => {
    emit('sendMail', formData.value); // Envoyer les données au parent
  };
  </script>
  