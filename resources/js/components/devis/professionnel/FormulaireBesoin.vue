<template>
  <section class="flex flex-col items-center justify-center min-h-screen w-full bg-color-dark px-sm py-sm gap-y-sm md:px-md md:py-0 md:gap-y-base lg:px-lg lg:gap-y-pc">

    <div v-if="errorSendMail" class="w-full lg:w-1/2 rounded-md bg-red-50 p-4 mb-12">
      <div class="flex">
        <div class="flex-shrink-0">
          <XCircleIcon class="h-8 w-8 text-red-400" aria-hidden="true" />
        </div>
        <div class="p_white ml-3">
          <h3 class="text-red-800">Une erreur est survenue dans votre soumission :</h3>
          <div class="mt-2 text-red-700">
            <ul role="list" class="list-disc space-y-1 pl-5">
              <li>{{ errorSendMail }}</li>
            </ul>
          </div>
        </div>
      </div>
    </div>

    <h1 class="title_base">Quels sont vos besoins pour cet événement ? Dites-nous tout !</h1>

    <form class="grid grid-cols-1 md:grid-cols-2 gap-sm md:gap-base lg:gap-pc w-full" @submit.prevent="submitForm">
      <!-- Prestation souhaitée (select) -->
      <div class="w-full lg:w-5/6 lg:ml-0 mx-auto">
        <label for="service" class="p_white">Prestation souhaitée *</label>
        <div class="relative">
          <select
            id="service"
            v-model="formData.service"
            class="mt-1 w-full rounded-md shadow-sm border-0 ring-1 ring-inset focus:ring-2 focus:ring-inset"
            :class="errors.service || apiErrors['besoins.service'] ? 'ring-red-300 focus:ring-red-500 text-red-900' : ''"
          >
            <option value="" disabled selected>Choisissez une prestation</option>
            <option value="Photobooth">Photobooth</option>
            <option value="Vidéobooth">Vidéobooth</option>
            <option value="Miroir Magique">Miroir Magique</option>
          </select>
          <div v-if="errors.service || apiErrors['besoins.service']" class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-8">
            <ExclamationCircleIcon class="h-7 w-7 text-red-500" aria-hidden="true" />
          </div>
        </div>
        <p class="mt-2 p_white text-red-600" v-if="errors.service">{{ errors.service }}</p>
        <p class="mt-2 p_white text-red-600" v-if="apiErrors['besoins.service']">{{ apiErrors['besoins.service'][0] }}</p>
      </div>

      <!-- Objectif de l'animation (select) -->
      <div class="w-full lg:w-5/6 lg:mr-0 mx-auto">
        <label for="objective" class="p_white">Objectif de l'animation *</label>
        <div class="relative">
          <select
            id="objective"
            v-model="formData.objective"
            class="mt-1 w-full rounded-md shadow-sm border-0 ring-1 ring-inset focus:ring-2 focus:ring-inset"
            :class="errors.objective || apiErrors['besoins.objective'] ? 'ring-red-300 focus:ring-red-500 text-red-900' : ''"
          >
            <option value="" disabled selected>Choisissez un objectif</option>
            <option value="Promouvoir une marque">Promouvoir une marque</option>
            <option value="Divertissement">Divertissement</option>
            <option value="Renforcement Image">Renforcement Image</option>
            <option value="Crée de l'engagement & de l'intéraction">Crée de l'engagement & de l'intéraction</option>
            <option value="Amélioration de la visibilité">Amélioration de la visibilité</option>
            <option value="Collecte de donneés">Collecte de donneés</option>
            <option value="Valorisation d'évènement">Valorisation d'évènement</option>
            <option value="Lancement de produits">Lancement de produits</option>
            <option value="Autres">Autres</option>
          </select>
          <div v-if="errors.objective || apiErrors['besoins.objective']" class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-8">
            <ExclamationCircleIcon class="h-7 w-7 text-red-500" aria-hidden="true" />
          </div>
        </div>
        <p class="mt-2 p_white text-red-600" v-if="errors.objective">{{ errors.objective }}</p>
        <p class="mt-2 p_white text-red-600" v-if="apiErrors['besoins.objective']">{{ apiErrors['besoins.objective'][0] }}</p>
      </div>

      <!-- Budget -->
      <div class="w-full lg:w-5/6 lg:ml-0 mx-auto">
        <label for="budget" class="p_white">Budget *</label>
        <div class="relative">
          <input
            type="number"
            v-model="formData.budget"
            placeholder="Exemple: 1500 €"
            id="budget"
            class="mt-1 w-full rounded-md shadow-sm border-0 ring-1 ring-inset focus:ring-2 focus:ring-inset placeholder:italic"
            :class="errors.budget || apiErrors['besoins.budget'] ? 'ring-red-300 focus:ring-red-500 text-red-900 placeholder:text-red-900' : ''"
          />
          <div v-if="errors.budget || apiErrors['besoins.budget']" class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-7">
            <ExclamationCircleIcon class="h-7 w-7 text-red-500" aria-hidden="true" />
          </div>
        </div>
        <p class="mt-2 p_white text-red-600" v-if="errors.budget">{{ errors.budget }}</p>
        <p class="mt-2 p_white text-red-600" v-if="apiErrors['besoins.budget']">{{ apiErrors['besoins.budget'][0] }}</p>
      </div>

      <!-- Format souhaité (select) -->
      <div class="w-full lg:w-5/6 lg:mr-0 mx-auto">
        <label for="format" class="p_white">Format souhaité *</label>
        <div class="relative">
          <select
            id="format"
            v-model="formData.format"
            class="mt-1 w-full rounded-md shadow-sm border-0 ring-1 ring-inset focus:ring-2 focus:ring-inset"
            :class="errors.format || apiErrors['besoins.format'] ? 'ring-red-300 focus:ring-red-500 text-red-900' : ''"
          >
            <option value="" disabled selected>Choisissez un format</option>
            <option value="Impression">Impression</option>
            <option value="Numériques 100% + Mail">Numériques 100% + Mail</option>
          </select>
          <div v-if="errors.format || apiErrors['besoins.format']" class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-8">
            <ExclamationCircleIcon class="h-7 w-7 text-red-500" aria-hidden="true" />
          </div>
        </div>
        <p class="mt-2 p_white text-red-600" v-if="errors.format">{{ errors.format }}</p>
        <p class="mt-2 p_white text-red-600" v-if="apiErrors['besoins.format']">{{ apiErrors['besoins.format'][0] }}</p>
      </div>

      <!-- Demande particulière (textarea) -->
      <div class="w-full mx-auto md:col-span-2">
        <label for="specialRequest" class="p_white">Demande particulière</label>
        <div class="relative">
          <textarea
            id="specialRequest"
            v-model="formData.specialRequest"
            placeholder="Exemple: Besoin de venir en avance afin de préparer les équipements"
            rows="5"
            class="mt-1 w-full rounded-md shadow-sm border-0 ring-1 ring-inset focus:ring-2 focus:ring-inset placeholder:italic"
            :class="errors.specialRequest || apiErrors['besoins.specialRequest'] ? 'ring-red-300 focus:ring-red-500 text-red-900 placeholder:text-red-900' : ''"
          ></textarea>
          <div v-if="errors.specialRequest || apiErrors['besoins.specialRequest']" class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
            <ExclamationCircleIcon class="h-7 w-7 text-red-500" aria-hidden="true" />
          </div>
        </div>
        <p class="mt-2 p_white text-red-600" v-if="errors.specialRequest">{{ errors.specialRequest }}</p>
        <p class="mt-2 p_white text-red-600" v-if="apiErrors['besoins.specialRequest']">{{ apiErrors['besoins.specialRequest'][0] }}</p>
      </div>

      <hr class="w-full border-t-2 border-white md:col-span-2">

      <!-- Bouton de soumission -->
      <div class="md:col-span-2 flex justify-between">
        <button @click="$emit('goToPrevious')" type="button" class="button_base">
          < Retour
        </button>

        <button :disabled="loadingSendMail" type="submit" class="button_base flex items-center justify-center">
          <svg v-if="loadingSendMail" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
          </svg>
          <span>Envoyer ></span>
        </button>
      </div>
    </form>
  </section>
</template>

<script setup>
import { ref } from 'vue';
import { defineEmits } from 'vue';
import { ExclamationCircleIcon, XCircleIcon } from '@heroicons/vue/20/solid';


// Événements émis par le composant
const emit = defineEmits(["goToPrevious", "goToNext", "updateStep"]);
// Props reçues du parent
const props = defineProps({
  information: Object,
  eventDetails: Object,
  jwtToken: String,
});

// Objet local pour stocker les données du formulaire
const formData = ref({
  service: '',
  objective: '',
  budget: '',
  format: '',
  specialRequest: ''
});

const loadingSendMail = ref(false);
const errorSendMail = ref(false);
const apiErrors = ref({});

const errors = ref({});

const validateForm = () => {
  errors.value = {};

  if (!formData.value.service) {
    errors.value.service = 'La prestation est requise.';
  }

  if (!formData.value.objective) {
    errors.value.objective = 'L\'objectif est requis.';
  }

  if (!formData.value.budget) {
    errors.value.budget = 'Le budget est requis.';
  }

  if (!formData.value.format) {
    errors.value.format = 'Le format est requis.';
  }

  return Object.keys(errors.value).length === 0;
};

const submitForm = async () => {

  if (validateForm()) {
    loadingSendMail.value = true;

    const allDataPro = {
      information: props.information,
      eventDetails: props.eventDetails,
      besoins: formData.value,
    };

    try {
      await axios.post('/api/send-email', allDataPro, {
        headers: {
          Authorization: `Bearer ${props.jwtToken}`,
        },
      });

      emit('goToNext');
    } catch (error) {
      errorSendMail.value = error.response?.data?.error;
      const errorsApi = error.response.data.errors
      const errorKeys = Object.keys(errorsApi);

      let errorsApiInformation = {};
      let errorsApiEvenement = {};
      let errorsApiBesoin = {};

      errorKeys.forEach((key) => {
        if (key.startsWith('information.')) {
          errorsApiInformation[key] = errorsApi[key];
        } else if (key.startsWith('eventDetails.')) {
          errorsApiEvenement[key] = errorsApi[key];
        } else if (key.startsWith('besoins.')) {
          errorsApiBesoin[key] = errorsApi[key];
        }
      });

      if (Object.keys(errorsApiInformation).length > 0) {
        emit('updateStep', 2, errorsApiInformation);
      } else if (Object.keys(errorsApiEvenement).length > 0) {
        emit('updateStep', 3, errorsApiEvenement);
      } else if (Object.keys(errorsApiBesoin).length > 0) {
        apiErrors.value = errorsApiBesoin;
      }
    } finally {
      loadingSendMail.value = false;
    }
  }
};
</script>