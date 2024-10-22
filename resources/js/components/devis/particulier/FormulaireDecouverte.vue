<template>
    <section class="flex flex-col lg:flex-row items-center justify-around bg-color-dark w-full min-h-screen px-sm py-sm gap-y-sm md:px-md md:py-mdm md:gap-y-base lg:px-lg lg:gap-y-pc">
        
      <div class="lg:w-1/2 w-full">
        
        <div v-if="apiErrorMessage" class="w-full rounded-md bg-red-50 p-4 mb-12">
          <div class="flex">
            <div class="flex-shrink-0">
              <XCircleIcon class="h-8 w-8 text-red-400" aria-hidden="true" />
            </div>
            <div class="p_white ml-3">
              <h3 class="text-red-800">{{ apiErrorMessage }}</h3>
            </div>
          </div>
        </div>  

        <h1 class="title_base">Vous avez presque terminé !</h1>

        <form class="grid grid-cols-1 gap-sm md:gap-base lg:gap-pc w-full" @submit.prevent="handleSubmit">
        
            <!-- Comment vous nous avez découvert -->
            <div class="w-full lg:w-5/6 mx-auto">
                <label for="objective" class="p_white">Comment nous avez-vous découvert ?</label>
                <div class="relative">
                <select
                    id="objective"
                    v-model="formData.decouverte.objective"
                    :class="[errors.objective || apiErrors?.decouverte?.objective ? 'ring-red-300 focus:ring-red-500 text-red-900' : '']"
                    class="mt-1 w-full rounded-md shadow-sm border-0 ring-1 ring-inset focus:ring-2 focus:ring-inset"
                >
                    <option value="" disabled selected>Choisissez une option</option>
                    <option value="Recommandation/Bouche à oreille">Recommandation/Bouche à oreille</option>
                    <option value="Recherche Google">Recherche Google</option>
                    <option value="Instagram">Instagram</option>
                    <option value="Facebook">Facebook</option>
                    <option value="Tiktok">Tiktok</option>
                    <option value="Évènement précédent">Évènement précédent</option>
                    <option value="Référence d'un prestataire">Référence d'un prestataire</option>
                    <option value="Wedding Planner">Wedding Planner</option>
                    <option value="Mariages.net">Mariages.net</option>
                    <option value="Salon du mariage">Salon du mariage</option>
                    <option value="Autre">Autre</option>
                </select>
                <div v-if="errors.objective || apiErrors?.decouverte?.objective" class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-8">
                    <ExclamationCircleIcon class="h-7 w-7 text-red-500" aria-hidden="true" />
                </div>
                </div>
                <p class="mt-2 p_white text-red-600" v-if="errors.objective">{{ errors.objective }}</p>
                <p class="mt-2 p_white text-red-600" v-if="apiErrors?.decouverte?.objective">{{ apiErrors?.decouverte?.objective[0] }}</p>
            </div>

            <!-- Type d'événement -->
            <div class="w-full lg:w-5/6 mx-auto">
                <label for="eventType" class="p_white">Typologie de l'évènement *</label>
                <div class="relative">
                <select
                    id="eventType"
                    v-model="formData.decouverte.eventType"
                    :class="[errors.eventType || apiErrors?.decouverte?.eventType ? 'ring-red-300 focus:ring-red-500 text-red-900' : '']"
                    class="mt-1 w-full rounded-md shadow-sm border-0 ring-1 ring-inset focus:ring-2 focus:ring-inset"
                >
                    <option value="" disabled selected>Choisissez un type d'évènement</option>
                    <option value="Mariage">Mariage</option>
                    <option value="Anniversaire">Anniversaire</option>
                    <option value="Soirée privée">Soirée privée</option>
                    <option value="Baby Shower">Baby Shower</option>
                    <option value="Gender Reveal">Gender Reveal</option>
                    <option value="Événement scolaire">Événement scolaire</option>
                    <option value="EVJF/EVG">EVJF/EVG</option>
                    <option value="Bar/Bat Mitzvah">Bar/Bat Mitzvah</option>
                    <option value="Autre">Autre</option>
                </select>
                <div v-if="errors.eventType || apiErrors?.decouverte?.eventType" class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-8">
                    <ExclamationCircleIcon class="h-7 w-7 text-red-500" aria-hidden="true" />
                </div>
                </div>
                <p class="mt-2 p_white text-red-600" v-if="errors.eventType">{{ errors.eventType }}</p>
                <p class="mt-2 p_white text-red-600" v-if="apiErrors?.decouverte?.eventType">{{ apiErrors?.decouverte?.eventType[0] }}</p>
            </div>

            <!-- Demande particulière (textarea) -->
            <div class="w-full lg:w-5/6 mx-auto">
                <label for="specialRequest" class="p_white">Demande particulière</label>
                <div class="relative">
                <textarea
                    id="specialRequest"
                    v-model="formData.decouverte.specialRequest"
                    placeholder="Exemple: Besoin de venir en avance afin de préparer les équipements"
                    rows="5"
                    class="mt-1 w-full rounded-md shadow-sm border-0 ring-1 ring-inset focus:ring-2 focus:ring-inset placeholder:italic"
                    :class="[errors.specialRequest || apiErrors?.decouverte?.specialRequest ? 'ring-red-300 focus:ring-red-500 text-red-900 placeholder:text-red-900' : '']"
                ></textarea>
                <div v-if="errors.specialRequest || apiErrors?.decouverte?.specialRequest" class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                    <ExclamationCircleIcon class="h-7 w-7 text-red-500" aria-hidden="true" />
                </div>
                </div>
                <p class="mt-2 p_white text-red-600" v-if="errors.specialRequest">{{ errors.specialRequest }}</p>
                <p class="mt-2 p_white text-red-600" v-if="apiErrors?.decouverte?.specialRequest">{{ apiErrors?.decouverte?.specialRequest[0] }}</p>
            </div>

          <hr class="w-full border-t-2 border-white">

          <!-- Bouton de soumission -->
          <div class="flex justify-between w-full lg:w-5/6 mx-auto mt-4">
            <button @click="$emit('goToPrevious')" type="button" class="button_base">
                < Retour
            </button>
            <button :disabled="loading" type="submit" class="button_base flex items-center justify-center">
                <svg v-if="loading" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span>Envoyer ></span>
              </button>
          </div>
        </form>
      </div>

      <!-- Détails de la commande -->
      <div class="lg:w-1/3 flex flex-col gap-8">
        <DetailCommande />

        <div class="bg-white rounded-md text-center p-4 flex flex-col gap-4">
          <h3 class="title_base text-black text-xl mb-4">Contactez-nous</h3>
          <p>Appelez-nous au 07.84.86.71.81 ou envoyez-nous un email à contact@soboothparis.com</p>
        </div>
      </div>
    </section>
</template>

  
<script setup>
  import { ExclamationCircleIcon, XCircleIcon } from '@heroicons/vue/20/solid';
  import DetailCommande from './commande/DetailCommande.vue';
  import { useFormDataParticulier } from '@/devis/particulier/stores/formData.js';
  import { storeToRefs } from 'pinia';
  
  const emit = defineEmits(['goToNext', 'goToPrevious']);

  const formStore = useFormDataParticulier()
  const {
    formData,
    errors,
    apiErrors,
    loading,
    apiErrorMessage,
  } = storeToRefs(formStore)

  const {
    submitDecouverteForm
  } = formStore

  const props = defineProps({
    jwtToken: String,
  });

  const handleSubmit = async () => {
    const responseSubmitForm = await submitDecouverteForm(props.jwtToken);

    const { updateStep, newStep } = responseSubmitForm

    if (updateStep === true) {
        emit('updateStep', newStep)
    } else if (responseSubmitForm === true) {
        emit('goToNext')
    }
};
</script>