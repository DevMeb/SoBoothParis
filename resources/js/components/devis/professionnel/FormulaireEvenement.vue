<template>
  <section class="flex flex-col items-center justify-center min-h-screen w-full bg-color-dark min-h-screen px-sm py-sm gap-y-sm md:px-md md:py-0 md:gap-y-base lg:px-lg lg:gap-y-pc">
    <h1 class="title_base whitespace-nowrap">Information sur l'évènement</h1>

    <form class="grid grid-cols-1 md:grid-cols-2 gap-sm md:gap-base lg:gap-pc w-full" @submit.prevent="submitForm">
      <!-- Première colonne : Lieu de l'événement -->
      <div class="w-full lg:w-5/6 mx-auto">
        <label for="eventLocation" class="p_white">Lieu de l'événement *</label>
        <div class="relative">
          <input
            type="text"
            id="eventLocation"
            v-model="form.eventLocation"
            placeholder="Exemple: Local, Salle, Chateau ..."
            :class="[
              'mt-1 w-full rounded-md shadow-sm border-0 ring-1 ring-inset focus:ring-2 focus:ring-inset placeholder:italic',
              errors.eventLocation || apiErrors['eventDetails.eventLocation'] ? 'ring-red-300 focus:ring-red-500 text-red-900 placeholder:text-red-900' : ''
            ]"
          />
          <div v-if="errors.eventLocation || apiErrors['eventDetails.eventLocation']" class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
            <ExclamationCircleIcon class="h-7 w-7 text-red-500" aria-hidden="true" />
          </div>
        </div>
        <p class="mt-2 p_white text-red-600" v-if="errors.eventLocation">{{ errors.eventLocation }}</p>
        <p class="mt-2 p_white text-red-600" v-if="apiErrors['eventDetails.eventLocation']">{{ apiErrors['eventDetails.eventLocation'][0] }}</p>
      </div>

      <!-- Date de l'événement -->
      <div class="w-full lg:w-5/6 mx-auto">
        <label for="eventDate" class="p_white">Date de l'événement *</label>
        <div class="relative">
          <input
            type="date"
            id="eventDate"
            v-model="form.eventDate"
            :class="[
              'mt-1 w-full rounded-md shadow-sm border-0 ring-1 ring-inset focus:ring-2 focus:ring-inset',
              errors.eventDate || apiErrors['eventDetails.eventDate'] ? 'ring-red-300 focus:ring-red-500 text-red-900' : ''
            ]"
          />
          <div v-if="errors.eventDate || apiErrors['eventDetails.eventDate']" class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-8">
            <ExclamationCircleIcon class="h-7 w-7 text-red-500" aria-hidden="true" />
          </div>
        </div>
        <p class="mt-2 p_white text-red-600" v-if="errors.eventDate">{{ errors.eventDate }}</p>
        <p class="mt-2 p_white text-red-600" v-if="apiErrors['eventDetails.eventDate']">{{ apiErrors['eventDetails.eventDate'][0] }}</p>
      </div>

      <!-- Deuxième ligne : Adresse -->
      <div class="w-full lg:w-5/6 mx-auto">
        <label for="address" class="p_white">Adresse *</label>
        <div class="relative">
          <input
            type="text"
            id="address"
            v-model="form.address"
            placeholder="Indiquez l'adresse complère du lieu"
            @input="getAddressSuggestions"
            :class="[
              'mt-1 w-full rounded-md shadow-sm border-0 ring-1 ring-inset focus:ring-2 focus:ring-inset placeholder:italic',
              errors.address || apiErrors['eventDetails.address'] ? 'ring-red-300 focus:ring-red-500 text-red-900 placeholder:text-red-900' : ''
            ]"
          />
          <ul v-if="addressSuggestions.length > 0" class="absolute z-10 bg-white shadow-lg max-h-40 overflow-auto w-full mt-1 address-suggestions">
            <li
              v-for="(suggestion, index) in addressSuggestions"
              :key="index"
              @click="selectAddress(suggestion)"
              class="p-2 cursor-pointer hover:bg-gray-200"
            >
              {{ suggestion.displayText }}
            </li>
          </ul>
          <div v-if="errors.address || apiErrors['eventDetails.address']" class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
            <ExclamationCircleIcon class="h-7 w-7 text-red-500" aria-hidden="true" />
          </div>
        </div>
        <p class="mt-2 p_white text-red-600" v-if="errors.address">{{ errors.address }}</p>
        <p class="mt-2 p_white text-red-600" v-if="apiErrors['eventDetails.address']">{{ apiErrors['eventDetails.address'][0] }}</p>
      </div>

      <!-- Ville et Code postal -->
      <div class="w-full lg:w-5/6 mx-auto grid grid-cols-3 gap-4">
        <div class="col-span-2">
          <label for="city" class="p_white">Ville *</label>
          <div class="relative">
            <input
              type="text"
              id="city"
              v-model="form.city"
              @input="getCitySuggestions"
              placeholder="Indiquez la ville de votre événement"
              :class="[
                'mt-1 w-full rounded-md shadow-sm border-0 ring-1 ring-inset focus:ring-2 focus:ring-inset placeholder:italic',
                errors.city || apiErrors['eventDetails.city'] ? 'ring-red-300 focus:ring-red-500 text-red-900 placeholder:text-red-900' : ''
              ]"
            />
            <ul v-if="citySuggestions.length > 0" class="absolute z-10 bg-white shadow-lg max-h-40 overflow-auto w-full mt-1 city-suggestions">
              <li
                v-for="(suggestion, index) in citySuggestions"
                :key="index"
                @click="selectCity(suggestion)"
                class="p-2 cursor-pointer hover:bg-gray-200"
              >
                {{ suggestion.displayText }}
              </li>
            </ul>
            <div v-if="errors.city || apiErrors['eventDetails.city']" class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
              <ExclamationCircleIcon class="h-7 w-7 text-red-500" aria-hidden="true" />
            </div>
          </div>
          <p class="mt-2 p_white text-red-600" v-if="errors.city">{{ errors.city }}</p>
          <p class="mt-2 p_white text-red-600" v-if="apiErrors['eventDetails.city']">{{ apiErrors['eventDetails.city'][0] }}</p>
        </div>

        <div>
          <label for="postalCode" class="p_white whitespace-nowrap">Code Postal *</label>
          <div class="relative">
            <input
              type="text"
              id="postalCode"
              v-model="form.postalCode"
              @input="getPostalCodeSuggestions"
              placeholder="Exemple: 75016"
              :class="[
                'mt-1 w-full rounded-md shadow-sm border-0 ring-1 ring-inset focus:ring-2 focus:ring-inset placeholder:italic',
                errors.postalCode || apiErrors['eventDetails.postalCode'] ? 'ring-red-300 focus:ring-red-500 text-red-900 placeholder:text-red-900' : ''
              ]"
            />
            <ul v-if="postalCodeSuggestions.length > 0" class="absolute z-10 bg-white shadow-lg max-h-40 overflow-auto w-full mt-1 postalcode-suggestions">
              <li
                v-for="(suggestion, index) in postalCodeSuggestions"
                :key="index"
                @click="selectPostalCode(suggestion)"
                class="p-2 cursor-pointer hover:bg-gray-200"
              >
                {{ suggestion.displayText }}
              </li>
            </ul>
            <div v-if="errors.postalCode || apiErrors['eventDetails.postalCode']" class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
              <ExclamationCircleIcon class="h-7 w-7 text-red-500" aria-hidden="true" />
            </div>
          </div>
          <p class="mt-2 p_white  text-red-600" v-if="errors.postalCode">{{ errors.postalCode }}</p>
          <p class="mt-2 p_white text-red-600" v-if="apiErrors['eventDetails.postalCode']">{{ apiErrors['eventDetails.postalCode'][0] }}</p>
        </div>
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
            :class="[
              'mt-1 w-full rounded-md shadow-sm border-0 ring-1 ring-inset focus:ring-2 focus:ring-inset placeholder:italic',
              errors.guestsNumber || apiErrors['eventDetails.guestsNumber'] ? 'ring-red-300 focus:ring-red-500 text-red-900 placeholder:text-red-900' : ''
            ]"
          />
          <div v-if="errors.guestsNumber || apiErrors['eventDetails.guestsNumber']" class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-7">
            <ExclamationCircleIcon class="h-7 w-7 text-red-500" aria-hidden="true" />
          </div>
        </div>
        <p class="mt-2 p_white text-red-600" v-if="errors.guestsNumber">{{ errors.guestsNumber }}</p>
        <p class="mt-2 p_white text-red-600" v-if="apiErrors['eventDetails.guestsNumber']">{{ apiErrors['eventDetails.guestsNumber'][0] }}</p>
      </div>

      <!-- Type d'événement -->
      <div class="w-full lg:w-5/6 mx-auto">
        <label for="eventType" class="p_white">Type d'événement *</label>
        <div class="relative">
          <select
            id="eventType"
            v-model="form.eventType"
            :class="[
              'mt-1 w-full rounded-md shadow-sm border-0 ring-1 ring-inset focus:ring-2 focus:ring-inset',
              errors.eventType || apiErrors['eventDetails.eventType'] ? 'ring-red-300 focus:ring-red-500 text-red-900' : ''
            ]"
          >
            <option value="" disabled selected>Choisissez un type d'évènement</option>
            <option value="Salon professionnel">Salon professionnel</option>
            <option value="Évènement sportif">Évènement sportif</option>
            <option value="Festival/Concert">Festival/Concert</option>
            <option value="Inauguration">Inauguration</option>
            <option value="Lancement de produit">Lancement de produit</option>
            <option value="Location longue durée">Location longue durée</option>
            <option value="Opération marketing">Opération marketing</option>
            <option value="Remise de diplôme">Remise de diplôme</option>
            <option value="Soirée interne">Soirée interne</option>
            <option value="Team Building">Team Building</option>
            <option value="Autre">Autre</option>
          </select>
          <div v-if="errors.eventType || apiErrors['eventDetails.eventType']" class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-8">
            <ExclamationCircleIcon class="h-7 w-7 text-red-500" aria-hidden="true" />
          </div>
        </div>
        <p class="mt-2 p_white text-red-600" v-if="errors.eventType">{{ errors.eventType }}</p>
        <p class="mt-2 p_white text-red-600" v-if="apiErrors['eventDetails.eventType']">{{ apiErrors['eventDetails.eventType'][0] }}</p>
      </div>

      <!-- Heure de début -->
      <div class="w-full lg:w-5/6 mx-auto">
        <label for="startTime" class="p_white">Heure de début *</label>
        <div class="relative">
          <input
            type="time"
            id="startTime"
            v-model="form.startTime"
            :class="[
              'mt-1 w-full rounded-md shadow-sm border-0 ring-1 ring-inset focus:ring-2 focus:ring-inset ',
              errors.startTime || apiErrors['eventDetails.startTime'] ? 'ring-red-300 focus:ring-red-500 text-red-900' : ''
            ]"
          />
          <div v-if="errors.startTime || apiErrors['eventDetails.startTime']" class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-9">
            <ExclamationCircleIcon class="h-7 w-7 text-red-500" aria-hidden="true" />
          </div>
        </div>
        <p class="mt-2 p_white text-red-600" v-if="errors.startTime">{{ errors.startTime }}</p>
        <p class="mt-2 p_white text-red-600" v-if="apiErrors['eventDetails.startTime']">{{ apiErrors['eventDetails.startTime'][0] }}</p>
      </div>

      <!-- Heure de fin -->
      <div class="w-full lg:w-5/6 mx-auto">
        <label for="endTime" class="p_white">Heure de fin *</label>
        <div class="relative">
          <input
            type="time"
            id="endTime"
            v-model="form.endTime"
            :class="[
              'mt-1 w-full rounded-md shadow-sm border-0 ring-1 ring-inset focus:ring-2 focus:ring-inset',
              errors.endTime || apiErrors['eventDetails.endTime'] ? 'ring-red-300 focus:ring-red-500 text-red-900' : ''
            ]"
          />
          <div v-if="errors.endTime || apiErrors['eventDetails.endTime']" class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-9">
            <ExclamationCircleIcon class="h-7 w-7 text-red-500" aria-hidden="true" />
          </div>
        </div>
        <p class="mt-2 p_white text-red-600" v-if="errors.endTime">{{ errors.endTime }}</p>
        <p class="mt-2 p_white text-red-600" v-if="apiErrors['eventDetails.endTime']">{{ apiErrors['eventDetails.endTime'][0] }}</p>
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
import { ref, onMounted, onBeforeUnmount } from 'vue';
import { defineEmits, defineProps } from 'vue';
import { ExclamationCircleIcon } from '@heroicons/vue/20/solid';

const emit = defineEmits(['goToNext', 'goToPrevious']);
const props = defineProps({
  apiErrors: Object
});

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

const addressSuggestions = ref([]);
const citySuggestions = ref([]);
const postalCodeSuggestions = ref([]);

const errors = ref({});

// Validation front-end
const validateForm = () => {
  errors.value = {};

  if (!form.value.eventLocation) {
    errors.value.eventLocation = 'Le lieu de l\'événement est requis.';
  }

  if (!form.value.eventDate) {
    errors.value.eventDate = 'La date de l\'événement est requise.';
  }

  if (!form.value.address) {
    errors.value.address = 'L\'adresse est requise.';
  }

  if (!form.value.city) {
    errors.value.city = 'La ville est requise.';
  }

  if (!form.value.postalCode) {
    errors.value.postalCode = 'Le code postal est requis.';
  }

  if (!form.value.guestsNumber) {
    errors.value.guestsNumber = 'Le nombre d\'invités est requis.';
  }

  if (!form.value.eventType) {
    errors.value.eventType = 'Le type d\'événement est requis.';
  }

  if (!form.value.startTime) {
    errors.value.startTime = 'L\'heure de début est requise.';
  }

  if (!form.value.endTime) {
    errors.value.endTime = 'L\'heure de fin est requise.';
  }

  if (form.value.startTime && form.value.endTime) {
    const startTime = new Date(`1970-01-01T${form.value.startTime}:00`);
    const endTime = new Date(`1970-01-01T${form.value.endTime}:00`);

    if (startTime >= endTime) {
      errors.value.endTime = 'L\'heure de fin doit être postérieure à l\'heure de début.';
      errors.value.startTime = 'L\'heure de début doit être antérieure à l\'heure de fin.';
    }
  }

  return Object.keys(errors.value).length === 0;
};

const submitForm = () => {
  if (validateForm()) {
    emit('goToNext', form.value);
  }
};

const getAddressSuggestions = async () => {
  if (form.value.address.length > 3 || (form.value.city || form.value.postalCode)) {
    try {
      const response = await axios.get(`https://api-adresse.data.gouv.fr/search/?q=${form.value.address}&city=${form.value.city}&postcode=${form.value.postalCode}&type=housenumber&limit=5`);
      
      console.log(response)

      addressSuggestions.value = response.data.features.map(feature => {
        const properties = feature.properties;

        return {
          city: properties.city,
          postalCode: properties.postcode,
          street: `${properties.housenumber} ${properties.street}`,
          displayText: `${properties.housenumber} ${properties.street}, ${properties.city}, ${properties.postcode}`
        }
      });

    } catch (error) {
      console.error('Erreur lors de la récupération des suggestions d\'adresse:', error);
    }
  } else {
    addressSuggestions.value = [];
  }
};

const selectAddress = (suggestion) => {
  form.value.address = suggestion.street;
  form.value.city = suggestion.city;
  form.value.postalCode = suggestion.postalCode;
  addressSuggestions.value = [];
};

// Fonction pour obtenir les suggestions de ville
const getCitySuggestions = async () => {
  if (form.value.city.length > 2) {
    try {
      const response = await axios.get(`https://geo.api.gouv.fr/communes?nom=${form.value.city}&fields=nom,codesPostaux&limit=5`);
      citySuggestions.value = response.data.map(city => {
        // S'assurer que le tableau codesPostaux existe et a au moins un élément
        const postalCode = city.codesPostaux && city.codesPostaux.length > 0 ? city.codesPostaux[0] : '';
        return {
          nom: city.nom,
          postalCode: postalCode,
          displayText: `${city.nom}, ${postalCode}`,  // Construire le texte affiché
          fullData: city,  // Stocker toutes les données au cas où on en aurait besoin
        };
      });
    } catch (error) {
      console.error('Erreur lors de la récupération des suggestions de ville:', error);
    }
  } else {
    citySuggestions.value = [];
  }
};

// Fonction pour sélectionner une ville
const selectCity = (suggestion) => {
  form.value.city = suggestion.nom;
  form.value.postalCode = suggestion.postalCode; 
  
  citySuggestions.value = [];
};


// Fonction pour obtenir les suggestions de code postal
const getPostalCodeSuggestions = async () => {
  if (form.value.postalCode.length >= 1) {
    try {
      const response = await axios.get(`https://geo.api.gouv.fr/communes?codePostal=${form.value.postalCode}&fields=nom,codesPostaux&limit=5`);
      console.log(response.data)
      postalCodeSuggestions.value = response.data.map(commune => {
        return {
          city: commune.nom,
          postalCode: commune.codesPostaux[0],
          displayText: `${commune.nom} ${commune.codesPostaux[0]}`
        };
      });
    } catch (error) {
      console.error('Erreur lors de la récupération des codes postaux:', error);
    }
  } else {
    postalCodeSuggestions.value = [];
  }
};

// Fonction pour sélectionner un code postal
const selectPostalCode = (suggestion) => {
  form.value.postalCode = suggestion.postalCode;
  form.value.city = suggestion.city;

  // Réinitialiser les suggestions après sélection
  postalCodeSuggestions.value = [];
};

// Fonction pour masquer les suggestions lorsqu'on clique en dehors
const handleClickOutside = (event) => {
  if (!event.target.closest('.address-suggestions')) {
    addressSuggestions.value = [];
  }
  if (!event.target.closest('.city-suggestions')) {
    citySuggestions.value = [];
  }
  if (!event.target.closest('.postalcode-suggestions')) {
    postalCodeSuggestions.value = [];
  }
};

// Ajouter l'écouteur d'événement lors du montage du composant
onMounted(() => {
  document.addEventListener('click', handleClickOutside);
});

// Retirer l'écouteur d'événement lorsque le composant est démonté
onBeforeUnmount(() => {
  document.removeEventListener('click', handleClickOutside);
});
</script>
