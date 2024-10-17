<template>
    <section class="flex flex-col items-center justify-center min-h-screen w-full bg-color-dark min-h-screen px-sm py-sm gap-y-sm md:px-md md:py-0 md:gap-y-base lg:px-lg lg:gap-y-pc">
      <h1 class="title_base whitespace-nowrap uppercase">Mon évènement</h1>
  
      <form class="grid grid-cols-1 gap-sm md:gap-base lg:gap-pc w-full" @submit.prevent="submitForm">
        <!-- Date de l'événement -->
        <div class="w-full lg:w-5/6 mx-auto">
          <label for="eventDate" class="p_white">Date de l'événement *</label>
          <div class="relative">
            <input
              type="date"
              id="eventDate"
              v-model="form.eventDate"
              :class="[errors.eventDate || apiErrors['eventDetails.eventDate'] ? 'ring-red-300 focus:ring-red-500 text-red-900' : '']"
              class="mt-1 w-full rounded-md shadow-sm border-0 ring-1 ring-inset focus:ring-2 focus:ring-inset"
            />
            <div v-if="errors.eventDate || apiErrors['eventDetails.eventDate']" class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-8">
              <ExclamationCircleIcon class="h-7 w-7 text-red-500" aria-hidden="true" />
            </div>
          </div>
          <p class="mt-2 p_white text-red-600" v-if="errors.eventDate">{{ errors.eventDate }}</p>
          <p class="mt-2 p_white text-red-600" v-if="apiErrors['eventDetails.eventDate']">{{ apiErrors['eventDetails.eventDate'][0] }}</p>
        </div>
      
        <!-- Lieu de l'évènement -->
        <div class="w-full lg:w-5/6 mx-auto">
          <label for="eventLocation" class="p_white">Lieu de l'évènement *</label>
          <div class="relative">
            <input
              type="text"
              id="eventLocation"
              placeholder="Lieu de l'évènement"
              v-model="form.eventLocation"
              :class="[errors.eventLocation || apiErrors['eventDetails.eventLocation'] ? 'ring-red-300 focus:ring-red-500 text-red-900' : '']"
              class="mt-1 w-full rounded-md shadow-sm border-0 ring-1 ring-inset focus:ring-2 focus:ring-inset"
            />
            <div v-if="errors.eventLocation || apiErrors['eventDetails.eventLocation']" class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-8">
              <ExclamationCircleIcon class="h-7 w-7 text-red-500" aria-hidden="true" />
            </div>
          </div>
          <p class="mt-2 p_white text-red-600" v-if="errors.eventLocation">{{ errors.eventLocation }}</p>
          <p class="mt-2 p_white text-red-600" v-if="apiErrors['eventDetails.eventLocation']">{{ apiErrors['eventDetails.eventLocation'][0] }}</p>
        </div>
      
        <!-- Nombre d'invités -->
        <div class="w-full lg:w-5/6 mx-auto">
          <label for="guestsNumber" class="p_white">Nombre d'invités *</label>
          <div class="relative">
            <input
              type="number"
              id="guestsNumber"
              v-model="form.guestsNumber"
              placeholder="Indiquez le nombre d'invité approximatif"
              :class="[errors.guestsNumber || apiErrors['eventDetails.guestsNumber'] ? 'ring-red-300 focus:ring-red-500 text-red-900 placeholder:text-red-900' : '']"
              class="mt-1 w-full rounded-md shadow-sm border-0 ring-1 ring-inset focus:ring-2 focus:ring-inset placeholder:italic"
            />
            <div v-if="errors.guestsNumber || apiErrors['eventDetails.guestsNumber']" class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-7">
              <ExclamationCircleIcon class="h-7 w-7 text-red-500" aria-hidden="true" />
            </div>
          </div>
          <p class="mt-2 p_white text-red-600" v-if="errors.guestsNumber">{{ errors.guestsNumber }}</p>
          <p class="mt-2 p_white text-red-600" v-if="apiErrors['eventDetails.guestsNumber']">{{ apiErrors['eventDetails.guestsNumber'][0] }}</p>
        </div>
      
        <!-- Adresse mail -->
        <div class="w-full lg:w-5/6 mx-auto">
          <label for="email" class="p_white">Adresse e-mail *</label>
          <div class="relative">
            <input
              type="email"
              id="email"
              v-model="form.email"
              placeholder="Indiquez votre email"
              :class="[errors.email || apiErrors['information.email'] ? 'ring-red-300 focus:ring-red-500 text-red-900 placeholder:text-red-900' : '']"
              class="mt-1 w-full rounded-md shadow-sm border-0 ring-1 ring-inset focus:ring-2 focus:ring-inset placeholder:italic"
            />
            <div v-if="errors.email || apiErrors['information.email']" class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
              <ExclamationCircleIcon class="h-7 w-7 text-red-500" aria-hidden="true" />
            </div>
          </div>
          <p class="mt-2 p_white text-red-600" v-if="errors.email">{{ errors.email }}</p>
          <p class="mt-2 p_white text-red-600" v-if="apiErrors['information.email']">{{ apiErrors['information.email'][0] }}</p>
        </div>
      
        <hr class="w-full border-t-2 border-white">
      
        <!-- Bouton de soumission -->
        <div class="flex justify-between w-full lg:w-5/6 mx-auto">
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
import { ExclamationCircleIcon } from '@heroicons/vue/20/solid';

const form = ref({
    eventDate: '',
    eventLocation: '',
    guestsNumber: '',
    email: '',
})

const props = defineProps({
  apiErrors: Object
});

const errors = ref({});

const emit = defineEmits(["goToPrevious", "goToNext"]);

const validateForm = () => {
  errors.value = {};

  if (!form.value.eventDate) {
    errors.value.eventDate = 'La date de l\'événement est requise.';
  }

  if (!form.value.eventLocation) {
    errors.value.eventLocation = 'Le lieu de l\'événement est requis.';
  }

  if (!form.value.guestsNumber) {
    errors.value.guestsNumber = 'Le nombre d\'invités est requis.';
  }

  if (!form.value.email) {
    errors.value.email = 'L\'email est requis.';
  } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.value.email)) {
    errors.value.email = 'L\'email est invalide.';
  }

  return Object.keys(errors.value).length === 0;
};

const submitForm = () => {
    if(validateForm()) {
      emit('goToNext', form.value);
    }
};
</script>