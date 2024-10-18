<template>
  <section class="flex flex-col items-center justify-center min-h-screen w-full bg-color-dark min-h-screen px-sm py-sm gap-y-sm md:px-md md:py-0 md:gap-y-base lg:px-lg lg:gap-y-pc">
    <h1 class="title_base whitespace-nowrap">Information sur l'évènement</h1>

    <form class="grid grid-cols-1 md:grid-cols-2 gap-sm md:gap-base lg:gap-pc w-full" @submit.prevent="handleSubmit">
      <!-- Première colonne : Lieu de l'événement -->
      <div class="w-full lg:w-5/6 mx-auto">
        <label for="eventLocation" class="p_white">Lieu de l'événement *</label>
        <div class="relative">
          <input
            type="text"
            id="eventLocation"
            v-model="formData.eventDetails.eventLocation"
            placeholder="Exemple: Local, Salle, Chateau ..."
            :class="[errors.eventLocation || apiErrors?.eventDetails?.eventLocation ? 'ring-red-300 focus:ring-red-500 text-red-900 placeholder:text-red-900' : '']"
            class="mt-1 w-full rounded-md shadow-sm border-0 ring-1 ring-inset focus:ring-2 focus:ring-inset placeholder:italic"
          />
          <div v-if="errors.eventLocation || apiErrors?.eventDetails?.eventLocation" class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
            <ExclamationCircleIcon class="h-7 w-7 text-red-500" aria-hidden="true" />
          </div>
        </div>
        <p class="mt-2 p_white text-red-600" v-if="errors.eventLocation">{{ errors.eventLocation }}</p>
        <p class="mt-2 p_white text-red-600" v-if="apiErrors?.eventDetails?.eventLocation">{{ apiErrors?.eventDetails?.eventLocation[0] }}</p>
      </div>
    
      <!-- Date de l'événement -->
      <div class="w-full lg:w-5/6 mx-auto">
        <label for="eventDate" class="p_white">Date de l'événement *</label>
        <div class="relative">
          <input
            type="date"
            id="eventDate"
            v-model="formData.eventDetails.eventDate"
            :class="[errors.eventDate || apiErrors?.eventDetails?.eventDate ? 'ring-red-300 focus:ring-red-500 text-red-900' : '']"
            class="mt-1 w-full rounded-md shadow-sm border-0 ring-1 ring-inset focus:ring-2 focus:ring-inset"
          />
          <div v-if="errors.eventDate || apiErrors?.eventDetails?.eventDate" class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-8">
            <ExclamationCircleIcon class="h-7 w-7 text-red-500" aria-hidden="true" />
          </div>
        </div>
        <p class="mt-2 p_white text-red-600" v-if="errors.eventDate">{{ errors.eventDate }}</p>
        <p class="mt-2 p_white text-red-600" v-if="apiErrors?.eventDetails?.eventDate">{{ apiErrors?.eventDetails?.eventDate[0] }}</p>
      </div>
    
      <!-- Adresse -->
      <div class="w-full lg:w-5/6 mx-auto">
        <label for="address" class="p_white">Adresse *</label>
        <div class="relative">
          <input
            type="text"
            id="address"
            v-model="formData.eventDetails.address"
            placeholder="Indiquez l'adresse complète du lieu"
            @input="getAddressSuggestions"
            :class="[errors.address || apiErrors?.eventDetails?.address ? 'ring-red-300 focus:ring-red-500 text-red-900 placeholder:text-red-900' : '']"
            class="mt-1 w-full rounded-md shadow-sm border-0 ring-1 ring-inset focus:ring-2 focus:ring-inset placeholder:italic"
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
          <div v-if="errors.address || apiErrors?.eventDetails?.address" class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
            <ExclamationCircleIcon class="h-7 w-7 text-red-500" aria-hidden="true" />
          </div>
        </div>
        <p class="mt-2 p_white text-red-600" v-if="errors.address">{{ errors.address }}</p>
        <p class="mt-2 p_white text-red-600" v-if="apiErrors?.eventDetails?.address">{{ apiErrors?.eventDetails?.address[0] }}</p>
      </div>
    
      <!-- Ville et Code postal -->
      <div class="w-full lg:w-5/6 mx-auto grid grid-cols-3 gap-4">
        <div class="col-span-2">
          <label for="city" class="p_white">Ville *</label>
          <div class="relative">
            <input
              type="text"
              id="city"
              v-model="formData.eventDetails.city"
              @input="getCitySuggestions"
              placeholder="Indiquez la ville de votre événement"
              :class="[errors.city || apiErrors?.eventDetails?.city ? 'ring-red-300 focus:ring-red-500 text-red-900 placeholder:text-red-900' : '']"
              class="mt-1 w-full rounded-md shadow-sm border-0 ring-1 ring-inset focus:ring-2 focus:ring-inset placeholder:italic"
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
            <div v-if="errors.city || apiErrors?.eventDetails?.city" class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
              <ExclamationCircleIcon class="h-7 w-7 text-red-500" aria-hidden="true" />
            </div>
          </div>
          <p class="mt-2 p_white text-red-600" v-if="errors.city">{{ errors.city }}</p>
          <p class="mt-2 p_white text-red-600" v-if="apiErrors?.eventDetails?.city">{{ apiErrors?.eventDetails?.city[0] }}</p>
        </div>
    
        <div>
          <label for="postalCode" class="p_white">Code Postal *</label>
          <div class="relative">
            <input
              type="text"
              id="postalCode"
              v-model="formData.eventDetails.postalCode"
              @input="getPostalCodeSuggestions"
              placeholder="Exemple: 75016"
              :class="[errors.postalCode || apiErrors?.eventDetails?.postalCode ? 'ring-red-300 focus:ring-red-500 text-red-900 placeholder:text-red-900' : '']"
              class="mt-1 w-full rounded-md shadow-sm border-0 ring-1 ring-inset focus:ring-2 focus:ring-inset placeholder:italic"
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
            <div v-if="errors.postalCode || apiErrors?.eventDetails?.postalCode" class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
              <ExclamationCircleIcon class="h-7 w-7 text-red-500" aria-hidden="true" />
            </div>
          </div>
          <p class="mt-2 p_white text-red-600" v-if="errors.postalCode">{{ errors.postalCode }}</p>
          <p class="mt-2 p_white text-red-600" v-if="apiErrors?.eventDetails?.postalCode">{{ apiErrors?.eventDetails?.postalCode[0] }}</p>
        </div>
      </div>
    
      <!-- Nombre d'invités -->
      <div class="w-full lg:w-5/6 mx-auto">
        <label for="guestsNumber" class="p_white">Nombre d'invités *</label>
        <div class="relative">
          <input
            type="number"
            id="guestsNumber"
            v-model="formData.eventDetails.guestsNumber"
            placeholder="Indiquez le nombre d'invités approximatif"
            :class="[errors.guestsNumber || apiErrors?.eventDetails?.guestsNumber ? 'ring-red-300 focus:ring-red-500 text-red-900 placeholder:text-red-900' : '']"
            class="mt-1 w-full rounded-md shadow-sm border-0 ring-1 ring-inset focus:ring-2 focus:ring-inset placeholder:italic"
          />
          <div v-if="errors.guestsNumber || apiErrors?.eventDetails?.guestsNumber" class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-7">
            <ExclamationCircleIcon class="h-7 w-7 text-red-500" aria-hidden="true" />
          </div>
        </div>
        <p class="mt-2 p_white text-red-600" v-if="errors.guestsNumber">{{ errors.guestsNumber }}</p>
        <p class="mt-2 p_white text-red-600" v-if="apiErrors?.eventDetails?.guestsNumber">{{ apiErrors?.eventDetails?.guestsNumber[0] }}</p>
      </div>
    
      <!-- Type d'événement -->
      <div class="w-full lg:w-5/6 mx-auto">
        <label for="eventType" class="p_white">Type d'événement *</label>
        <div class="relative">
          <select
            id="eventType"
            v-model="formData.eventDetails.eventType"
            :class="[errors.eventType || apiErrors?.eventDetails?.eventType ? 'ring-red-300 focus:ring-red-500 text-red-900' : '']"
            class="mt-1 w-full rounded-md shadow-sm border-0 ring-1 ring-inset focus:ring-2 focus:ring-inset"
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
          <div v-if="errors.eventType || apiErrors?.eventDetails?.eventType" class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-8">
            <ExclamationCircleIcon class="h-7 w-7 text-red-500" aria-hidden="true" />
          </div>
        </div>
        <p class="mt-2 p_white text-red-600" v-if="errors.eventType">{{ errors.eventType }}</p>
        <p class="mt-2 p_white text-red-600" v-if="apiErrors?.eventDetails?.eventType">{{ apiErrors?.eventDetails?.eventType[0] }}</p>
      </div>
    
      <!-- Heure de début -->
      <div class="w-full lg:w-5/6 mx-auto">
        <label for="startTime" class="p_white">Heure de début *</label>
        <div class="relative">
          <input
            type="time"
            id="startTime"
            v-model="formData.eventDetails.startTime"
            :class="[errors.startTime || apiErrors?.eventDetails?.startTime ? 'ring-red-300 focus:ring-red-500 text-red-900' : '']"
            class="mt-1 w-full rounded-md shadow-sm border-0 ring-1 ring-inset focus:ring-2 focus:ring-inset"
          />
          <div v-if="errors.startTime || apiErrors?.eventDetails?.startTime" class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-9">
            <ExclamationCircleIcon class="h-7 w-7 text-red-500" aria-hidden="true" />
          </div>
        </div>
        <p class="mt-2 p_white text-red-600" v-if="errors.startTime">{{ errors.startTime }}</p>
        <p class="mt-2 p_white text-red-600" v-if="apiErrors?.eventDetails?.startTime">{{ apiErrors?.eventDetails?.startTime[0] }}</p>
      </div>
    
      <!-- Heure de fin -->
      <div class="w-full lg:w-5/6 mx-auto">
        <label for="endTime" class="p_white">Heure de fin *</label>
        <div class="relative">
          <input
            type="time"
            id="endTime"
            v-model="formData.eventDetails.endTime"
            :class="[errors.endTime || apiErrors?.eventDetails?.endTime ? 'ring-red-300 focus:ring-red-500 text-red-900' : '']"
            class="mt-1 w-full rounded-md shadow-sm border-0 ring-1 ring-inset focus:ring-2 focus:ring-inset"
          />
          <div v-if="errors.endTime || apiErrors?.eventDetails?.endTime" class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-9">
            <ExclamationCircleIcon class="h-7 w-7 text-red-500" aria-hidden="true" />
          </div>
        </div>
        <p class="mt-2 p_white text-red-600" v-if="errors.endTime">{{ errors.endTime }}</p>
        <p class="mt-2 p_white text-red-600" v-if="apiErrors?.eventDetails?.endTime">{{ apiErrors?.eventDetails?.endTime[0] }}</p>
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
import { useFormDataPro } from '@/devis/professionnel/stores/formData';
import { storeToRefs } from 'pinia';

const emit = defineEmits(['goToNext', 'goToPrevious']);
const props = defineProps({
  apiErrors: Object
});

const formStore = useFormDataPro();
const { formData, errors, apiErrors } = storeToRefs(formStore);
const { submitEventDetailsForm } = formStore;

const addressSuggestions = ref([]);
const citySuggestions = ref([]);
const postalCodeSuggestions = ref([]);

const getAddressSuggestions = async () => {
  if (formData.value.eventDetails.address.length > 3 || (formData.value.eventDetails.city || formData.value.eventDetails.postalCode)) {
    try {
      const response = await axios.get(`https://api-adresse.data.gouv.fr/search/?q=${formData.value.eventDetails.address}&city=${formData.value.eventDetails.city}&postcode=${formData.value.eventDetails.postalCode}&type=housenumber&limit=5`);
      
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
  formData.value.eventDetails.address = suggestion.street;
  formData.value.eventDetails.city = suggestion.city;
  formData.value.eventDetails.postalCode = suggestion.postalCode;
  addressSuggestions.value = [];
};

// Fonction pour obtenir les suggestions de ville
const getCitySuggestions = async () => {
  if (formData.value.eventDetails.city.length > 2) {
    try {
      const response = await axios.get(`https://geo.api.gouv.fr/communes?nom=${formData.value.eventDetails.city}&fields=nom,codesPostaux&limit=5`);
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
  formData.value.eventDetails.city = suggestion.nom;
  formData.value.eventDetails.postalCode = suggestion.postalCode; 
  
  citySuggestions.value = [];
};

// Fonction pour obtenir les suggestions de code postal
const getPostalCodeSuggestions = async () => {
  if (formData.value.eventDetails.postalCode.length >= 1) {
    try {
      const response = await axios.get(`https://geo.api.gouv.fr/communes?codePostal=${formData.value.eventDetails.postalCode}&fields=nom,codesPostaux&limit=5`);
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
  formData.value.eventDetails.postalCode = suggestion.postalCode;
  formData.value.eventDetails.city = suggestion.city;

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

const handleSubmit = () => {
  submitEventDetailsForm(() => {
    emit('goToNext');
  });
};
</script>
