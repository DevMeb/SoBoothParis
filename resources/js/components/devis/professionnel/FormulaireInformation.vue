<template>
    <section class="flex flex-col items-center justify-center mx-auto bg-color-dark w-3/4 p-8 my-12 rounded-3xl">
      <h1 class="title_base">Et si on discutait ensemble ?</h1>
  
      <div class="flex flex-col my-12 px-1 md:px-4 lg:px-8 space-y-8 font-normal">
        <p class="p_white">
          Vous cherchez une animation unique pour votre événement ? 
          Notre équipe d’experts est à votre disposition pour vous accompagner tout au long du projet !
        </p>
  
        <p class="p_white">
          Dites-nous en un peu plus sur votre projet, et nous vous contacterons rapidement pour en discuter.
        </p>
      </div>
  
      <form class="grid grid-cols-1 md:grid-cols-2 gap-6 w-full" @submit.prevent="submitForm">
        <!-- Première colonne -->
        <div class="w-full lg:w-5/6 mx-auto">
          <label for="firstName" class="p_white">Prénom</label>
          <input type="text" id="firstName" v-model="form.firstName" class="mt-1 w-full rounded-md shadow-sm">
        </div>
  
        <div class="w-full lg:w-5/6 mx-auto">
          <label for="lastName" class="p_white">Nom</label>
          <input type="text" id="lastName" v-model="form.lastName" class="mt-1 w-full rounded-md shadow-sm">
        </div>
  
        <!-- Deuxième ligne -->
        <div class="w-full lg:w-5/6 mx-auto">
          <label for="email" class="p_white">Email</label>
          <input type="email" id="email" v-model="form.email" class="mt-1 w-full rounded-md shadow-sm">
        </div>
  
        <div class="w-full lg:w-5/6 mx-auto">
          <label for="phone" class="p_white">Numéro de téléphone</label>
          <input type="tel" id="phone" v-model="form.phone" class="mt-1 w-full rounded-md shadow-sm">
        </div>
  
        <!-- Troisième ligne -->
        <div class="w-full lg:w-5/6 mx-auto">
          <label for="institutionName" class="p_white">Nom de l'établissement</label>
          <input type="text" id="institutionName" v-model="form.institutionName" class="mt-1 w-full rounded-md shadow-sm">
        </div>
  
        <div class="w-full lg:w-5/6 mx-auto">
          <label for="role" class="p_white whitespace-nowrap">Fonction au sein de l'établissement</label>
          <input type="text" id="role" v-model="form.role" class="mt-1 w-full rounded-md shadow-sm">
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
  
  const form = ref({
    firstName: '',
    lastName: '',
    email: '',
    phone: '',
    institutionName: '',
    role: ''
  });

  const submitForm = () => {
    emit('goToNext', form.value); // Envoyer les données au parent
  };
</script>