<template>
    <section class="flex flex-col lg:flex-row items-center justify-around bg-color-dark w-full min-h-screen px-sm py-sm gap-y-sm md:px-md md:py-0 md:gap-y-base lg:px-lg lg:gap-y-pc">
      <div class="lg:w-1/2 w-full">
        <h1 class="title_base">Comment pouvons-nous vous joindre ?</h1>

        <form class="grid grid-cols-1 gap-sm md:gap-base lg:gap-pc w-full" @submit.prevent="submitForm">
          
          <!-- Champ Nom -->
          <div class="w-full lg:w-5/6 mx-auto">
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
          
          <!-- Champ Prénom -->
          <div class="w-full mx-auto lg:w-5/6">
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

          <!-- Champ Numéro de téléphone -->
          <div class="w-full lg:w-5/6 mx-auto">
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

          <hr class="w-full border-t-2 border-white">

          <!-- Bouton de soumission -->
          <div class="flex justify-between w-full lg:w-5/6 mx-auto mt-4">
            <button @click="$emit('goToPrevious')" type="button" class="button_base">
                < Retour
            </button>
            <button type="submit" class="button_base">
                Continuer >
            </button>
          </div>
        </form>
      </div>

      <!-- Détails de la commande -->
      <div class="lg:w-1/3 flex flex-col gap-8">
        <DetailCommande :eventDetails="eventDetails" />

        <div class="bg-white rounded-md text-center p-4 flex flex-col gap-4">
          <h3 class="title_base text-black text-xl mb-4">Contactez-nous</h3>
          <p>Appelez-nous au 07.84.86.71.81 ou envoyez-nous un email à contact@soboothparis.com</p>
        </div>
      </div>
    </section>
</template>

  
  <script setup>
  import { ref } from 'vue';
  import { defineEmits } from 'vue';
  import { ExclamationCircleIcon } from '@heroicons/vue/20/solid'
  import DetailCommande from './commande/DetailCommande.vue';

  
  const emit = defineEmits(['goToNext', 'goToPrevious']);
  
  const props = defineProps({
    apiErrors: {
        type: Object,
        required: true
    },
    eventDetails: {
      type: Object,
      required: true,
    }
  });

  const form = ref({
    firstName: '',
    lastName: '',
    phone: '',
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

  if (!form.value.phone) {
    errors.value.phone = 'Le numéro de téléphone est requis.';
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