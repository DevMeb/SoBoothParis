<template>
    <section class="flex flex-col items-center justify-center bg-color-dark w-full min-h-screen px-sm py-sm gap-y-sm md:px-md md:py-0 md:gap-y-base lg:px-lg lg:gap-y-pc">
      <h1 class="title_base">Et si on discutait ?</h1>
  
      <div class="flex flex-col gap-y-sm md:gap-y-base lg:gap-y-pc font-normal">
        <p class="p_white">
          Vous cherchez une animation unique pour votre événement ? 
          Notre équipe d’experts est à votre disposition pour vous accompagner tout au long du projet !
        </p>
  
        <p class="p_white">
          Dites-nous en un peu plus sur votre projet, et nous vous contacterons rapidement pour en discuter.
        </p>
      </div>
  
      <form class="grid grid-cols-1 md:grid-cols-2 gap-sm md:gap-base lg:gap-pc w-full" @submit.prevent="submitForm">
          <!-- Champ Prénom -->
          <div class="w-full mx-auto lg:w-5/6 lg:ml-0">
              <label for="firstName" class="p_white">Prénom *</label>
              <div class="relative">
                  <input
                      type="text"
                      id="firstName"
                      v-model="form.firstName"
                      placeholder="Indiquez votre nom complet"
                      class="mt-1 w-full rounded-md shadow-sm border-0 ring-1 ring-inset focus:ring-2 focus:ring-inset placeholder:italic"
                      :class="[errors.firstName || apiErrors['information.firstName'] ? 'ring-red-300 focus:ring-red-500 text-red-900 placeholder:text-red-900' : '']"
                  />
                  <div v-if="errors.firstName || apiErrors['information.firstName']" class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                      <ExclamationCircleIcon class="h-7 w-7 text-red-500" aria-hidden="true" />
                  </div>
              </div>
              <p class="mt-2 p_white text-red-600" v-if="errors.firstName">{{ errors.firstName }}</p>
              <p class="mt-2 p_white text-red-600" v-if="apiErrors['information.firstName']">{{ apiErrors['information.firstName'][0] }}</p>
          </div>
      
          <!-- Champ Nom -->
          <div class="w-full lg:w-5/6 mx-auto lg:mr-0">
              <label for="lastName" class="p_white">Nom *</label>
              <div class="relative">
                  <input
                      type="text"
                      id="lastName"
                      v-model="form.lastName"
                      placeholder="Indiquez votre prénom"
                      class="mt-1 w-full rounded-md shadow-sm border-0 ring-1 ring-inset focus:ring-2 focus:ring-inset placeholder:italic"
                      :class="[errors.lastName || apiErrors['information.lastName'] ? 'ring-red-300 focus:ring-red-500 text-red-900 placeholder:text-red-900' : '']"
                  />
                  <div v-if="errors.lastName || apiErrors['information.lastName']" class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                      <ExclamationCircleIcon class="h-7 w-7 text-red-500" aria-hidden="true" />
                  </div>
              </div>
              <p class="mt-2 p_white text-red-600" v-if="errors.lastName">{{ errors.lastName }}</p>
              <p class="mt-2 p_white text-red-600" v-if="apiErrors['information.lastName']">{{ apiErrors['information.lastName'][0] }}</p>
          </div>
      
          <!-- Champ Email -->
          <div class="w-full lg:w-5/6 mx-auto lg:ml-0">
              <label for="email" class="p_white">Email *</label>
              <div class="relative">
                  <input
                      type="email"
                      id="email"
                      v-model="form.email"
                      placeholder="Indiquez votre email"
                      class="mt-1 w-full rounded-md shadow-sm border-0 ring-1 ring-inset focus:ring-2 focus:ring-inset placeholder:italic"
                      :class="[errors.email || apiErrors['information.email'] ? 'ring-red-300 focus:ring-red-500 text-red-900 placeholder:text-red-900' : '']"
                  />
                  <div v-if="errors.email || apiErrors['information.email']" class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                      <ExclamationCircleIcon class="h-7 w-7 text-red-500" aria-hidden="true" />
                  </div>
              </div>
              <p class="mt-2 p_white text-red-600" v-if="errors.email">{{ errors.email }}</p>
              <p class="mt-2 p_white text-red-600" v-if="apiErrors['information.email']">{{ apiErrors['information.email'][0] }}</p>
          </div>
      
          <!-- Champ Numéro de téléphone -->
          <div class="w-full lg:w-5/6 mx-auto lg:mr-0">
              <label for="phone" class="p_white">Numéro de téléphone *</label>
              <div class="relative">
                  <input
                      type="tel"
                      id="phone"
                      v-model="form.phone"
                      placeholder="Ajoutez votre numéro pour vous contacter"
                      class="mt-1 w-full rounded-md shadow-sm border-0 ring-1 ring-inset focus:ring-2 focus:ring-inset placeholder:italic"
                      :class="[errors.phone || apiErrors['information.phone'] ? 'ring-red-300 focus:ring-red-500 text-red-900 placeholder:text-red-900' : '']"
                  />
                  <div v-if="errors.phone || apiErrors['information.phone']" class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                      <ExclamationCircleIcon class="h-7 w-7 text-red-500" aria-hidden="true" />
                  </div>
              </div>
              <p class="mt-2 p_white text-red-600" v-if="errors.phone">{{ errors.phone }}</p>
              <p class="mt-2 p_white text-red-600" v-if="apiErrors['information.phone']">{{ apiErrors['information.phone'][0] }}</p>
          </div>
      
          <!-- Champ Nom de l'établissement -->
          <div class="w-full lg:w-5/6 mx-auto lg:ml-0">
              <label for="institutionName" class="p_white">Nom de l'établissement *</label>
              <div class="relative">
                  <input
                      type="text"
                      id="institutionName"
                      v-model="form.institutionName"
                      placeholder="Indiquez le nom de votre entreprise"
                      class="mt-1 w-full rounded-md shadow-sm border-0 ring-1 ring-inset focus:ring-2 focus:ring-inset placeholder:italic"
                      :class="[errors.institutionName || apiErrors['information.institutionName'] ? 'ring-red-300 focus:ring-red-500 text-red-900 placeholder:text-red-900' : '']"
                  />
                  <div v-if="errors.institutionName || apiErrors['information.institutionName']" class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                      <ExclamationCircleIcon class="h-7 w-7 text-red-500" aria-hidden="true" />
                  </div>
              </div>
              <p class="mt-2 p_white text-red-600" v-if="errors.institutionName">{{ errors.institutionName }}</p>
              <p class="mt-2 p_white text-red-600" v-if="apiErrors['information.institutionName']">{{ apiErrors['information.institutionName'][0] }}</p>
          </div>
      
          <!-- Champ Fonction -->
          <div class="w-full lg:w-5/6 mx-auto lg:mr-0">
              <label for="role" class="p_white whitespace-nowrap">Fonction au sein de l'établissement *</label>
              <div class="relative">
                  <input
                      type="text"
                      id="role"
                      v-model="form.role"
                      placeholder="Exemple: Directeur, RH ..."
                      class="mt-1 w-full rounded-md shadow-sm border-0 ring-1 ring-inset focus:ring-2 focus:ring-inset placeholder:italic"
                      :class="[errors.role || apiErrors['information.role'] ? 'ring-red-300 focus:ring-red-500 text-red-900 placeholder:text-red-900  ' : '']"
                  />
                  <div v-if="errors.role || apiErrors['information.role']" class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                      <ExclamationCircleIcon class="h-7 w-7 text-red-500" aria-hidden="true" />
                  </div>
              </div>
              <p class="mt-2 p_white text-red-600" v-if="errors.role">{{ errors.role }}</p>
              <p class="mt-2 p_white text-red-600" v-if="apiErrors['information.role']">{{ apiErrors['information.role'][0] }}</p>
          </div>
      
          <hr class="w-full border-t-2 border-white md:col-span-2">
      
          <!-- Bouton de soumission -->
          <div class="md:col-span-2 flex justify-between">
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
  import { ExclamationCircleIcon } from '@heroicons/vue/20/solid'
  
  const emit = defineEmits(['goToNext', 'goToPrevious']);
  
  const props = defineProps({
    apiErrors: Object
  });

  const form = ref({
    firstName: '',
    lastName: '',
    email: '',
    phone: '',
    institutionName: '',
    role: ''
  });

  const errors = ref({});

  const validateForm = () => {
  errors.value = {};

  if (!form.value.firstName) {
    errors.value.firstName = 'Le prénom est requis.';
  }
  
  if (!form.value.lastName) {
    errors.value.lastName = 'Le nom est requis.';
  }

  if (!form.value.email) {
    errors.value.email = 'L\'email est requis.';
  } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.value.email)) {
    errors.value.email = 'L\'email est invalide.';
  }

  if (!form.value.phone) {
    errors.value.phone = 'Le numéro de téléphone est requis.';
  }

  if (!form.value.institutionName) {
    errors.value.institutionName = 'Le nom de l\'établissement est requis.';
  }

  if (!form.value.role) {
    errors.value.role = 'La fonction est requise.';
  }

  // Retourne `true` si le formulaire est valide, sinon `false`
  return Object.keys(errors.value).length === 0;
};

  const submitForm = () => {
    if(validateForm()) {
      emit('goToNext', form.value);
    }
  };
</script>