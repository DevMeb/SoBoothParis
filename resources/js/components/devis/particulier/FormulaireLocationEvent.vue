<template>
    <section class="flex flex-col lg:flex-row items-center justify-around bg-color-dark w-full min-h-screen px-sm py-sm gap-y-sm md:px-md md:py-mdm md:gap-y-base lg:px-lg lg:gap-y-pc">
      <div class="lg:w-1/2 w-full">
        <h1 class="title_base">Lieu de l'événement</h1>

        <form class="grid grid-cols-1 gap-sm md:gap-base lg:gap-pc w-full" @submit.prevent="handleSubmit">
          
          <!-- Champ Nom de la salle -->
          <div class="w-full lg:w-5/6 mx-auto">
            <label for="roomName" class="p_white">Nom de la salle *</label>
            <div class="relative">
                <input
                    type="text"
                    id="roomName"
                    v-model="formData.locationEvent.roomName"
                    placeholder="Indiquez le nom de la salle de votre événement"
                    class="mt-1 w-full rounded-md shadow-sm border-0 ring-1 ring-inset focus:ring-2 focus:ring-inset placeholder:italic"
                    :class="[errors.roomName || apiErrors?.locationEvent?.roomName ? 'ring-red-300 focus:ring-red-500 text-red-900 placeholder:text-red-900' : '']"
                />
                <div v-if="errors.roomName || apiErrors?.locationEvent?.roomName" class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                    <ExclamationCircleIcon class="h-7 w-7 text-red-500" aria-hidden="true" />
                </div>
            </div>
            <p class="mt-2 p_white text-red-600" v-if="errors.roomName">{{ errors.roomName }}</p>
            <p class="mt-2 p_white text-red-600" v-if="apiErrors?.locationEvent?.roomName">{{ apiErrors?.locationEvent?.roomName[0] }}</p>
          </div>
          
          <!-- Adresse -->
          <div class="w-full lg:w-5/6 mx-auto">
            <label for="address" class="p_white">Adresse *</label>
            <div class="relative">
              <input
                type="text"
                id="address"
                v-model="formData.locationEvent.address"
                placeholder="Indiquez l'adresse complète du lieu"
                @input="getAddressSuggestions"
                :class="[errors.address || apiErrors?.locationEvent?.address ? 'ring-red-300 focus:ring-red-500 text-red-900 placeholder:text-red-900' : '']"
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
              <div v-if="errors.address || apiErrors?.locationEvent?.address" class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                <ExclamationCircleIcon class="h-7 w-7 text-red-500" aria-hidden="true" />
              </div>
            </div>
            <p class="mt-2 p_white text-red-600" v-if="errors.address">{{ errors.address }}</p>
            <p class="mt-2 p_white text-red-600" v-if="apiErrors?.locationEvent?.address">{{ apiErrors?.locationEvent?.address[0] }}</p>
          </div>
        
          <!-- Ville et Code postal -->
          <div class="w-full lg:w-5/6 mx-auto grid grid-cols-3 gap-4">
            <div class="col-span-2">
              <label for="city" class="p_white">Ville *</label>
              <div class="relative">
                <input
                  type="text"
                  id="city"
                  v-model="formData.locationEvent.city"
                  @input="getCitySuggestions"
                  placeholder="Indiquez la ville de votre événement"
                  :class="[errors.city || apiErrors?.locationEvent?.city ? 'ring-red-300 focus:ring-red-500 text-red-900 placeholder:text-red-900' : '']"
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
                <div v-if="errors.city || apiErrors?.locationEvent?.city" class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                  <ExclamationCircleIcon class="h-7 w-7 text-red-500" aria-hidden="true" />
                </div>
              </div>
              <p class="mt-2 p_white text-red-600" v-if="errors.city">{{ errors.city }}</p>
              <p class="mt-2 p_white text-red-600" v-if="apiErrors?.locationEvent?.city">{{ apiErrors?.locationEvent?.city[0] }}</p>
            </div>
        
            <div>
              <label for="postalCode" class="p_white">Code Postal *</label>
              <div class="relative">
                <input
                  type="text"
                  id="postalCode"
                  v-model="formData.locationEvent.postalCode"
                  @input="getPostalCodeSuggestions"
                  placeholder="Exemple: 75016"
                  :class="[errors.postalCode || apiErrors?.locationEvent?.postalCode ? 'ring-red-300 focus:ring-red-500 text-red-900 placeholder:text-red-900' : '']"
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
                <div v-if="errors.postalCode || apiErrors?.locationEvent?.postalCode" class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                  <ExclamationCircleIcon class="h-7 w-7 text-red-500" aria-hidden="true" />
                </div>
              </div>
              <p class="mt-2 p_white text-red-600" v-if="errors.postalCode">{{ errors.postalCode }}</p>
              <p class="mt-2 p_white text-red-600" v-if="apiErrors?.locationEvent?.postalCode">{{ apiErrors?.locationEvent?.postalCode[0] }}</p>
            </div>
          </div>

          <!-- Heure de début -->
          <div class="w-full lg:w-5/6 mx-auto">
            <label for="startTime" class="p_white">Heure de début *</label>
            <div class="relative">
              <input
                type="time"
                id="startTime"
                v-model="formData.locationEvent.startTime"
                :class="[errors.startTime || apiErrors?.locationEvent?.startTime ? 'ring-red-300 focus:ring-red-500 text-red-900' : '']"
                class="mt-1 w-full rounded-md shadow-sm border-0 ring-1 ring-inset focus:ring-2 focus:ring-inset"
              />
              <div v-if="errors.startTime || apiErrors?.locationEvent?.startTime" class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-9">
                <ExclamationCircleIcon class="h-7 w-7 text-red-500" aria-hidden="true" />
              </div>
            </div>
            <p class="mt-2 p_white text-red-600" v-if="errors.startTime">{{ errors.startTime }}</p>
            <p class="mt-2 p_white text-red-600" v-if="apiErrors?.locationEvent?.startTime">{{ apiErrors?.locationEvent?.startTime[0] }}</p>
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
        <DetailCommande />

        <div class="bg-white rounded-md text-center p-4 flex flex-col gap-4">
          <h3 class="title_base text-black text-xl mb-4">Contactez-nous</h3>
          <p>Appelez-nous au 07.84.86.71.81 ou envoyez-nous un email à contact@soboothparis.com</p>
        </div>
      </div>
    </section>
</template>

  
  <script setup>
  import { ExclamationCircleIcon } from '@heroicons/vue/20/solid'
  import DetailCommande from './commande/DetailCommande.vue';
  import { useFormDataParticulier } from '@/devis/particulier/stores/formData.js';
  import { storeToRefs } from 'pinia';
  import { ref } from 'vue';
  
  const emit = defineEmits(['goToNext', 'goToPrevious']);

  const formStore = useFormDataParticulier()
  const {
    formData,
    errors,
    apiErrors,
  } = storeToRefs(formStore)

  const {
    submitLocationEventForm
  } = formStore

  const addressSuggestions = ref([]);
  const citySuggestions = ref([]);
  const postalCodeSuggestions = ref([]);

  const getAddressSuggestions = async () => {
  if (formData.value.locationEvent.address.length > 3 ) {
    try {
      const response = await axios.get(`https://api-adresse.data.gouv.fr/search/?q=${formData.value.locationEvent.address}&city=${formData.value.locationEvent.city}&postcode=${formData.value.locationEvent.postalCode}&type=housenumber&limit=5`);
      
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
  formData.value.locationEvent.address = suggestion.street;
  formData.value.locationEvent.city = suggestion.city;
  formData.value.locationEvent.postalCode = suggestion.postalCode;
  addressSuggestions.value = [];
};

// Fonction pour obtenir les suggestions de ville
const getCitySuggestions = async () => {
  if (formData.value.locationEvent.city.length > 2) {
    try {
      const response = await axios.get(`https://geo.api.gouv.fr/communes?nom=${formData.value.locationEvent.city}&fields=nom,codesPostaux&limit=5`);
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
  formData.value.locationEvent.city = suggestion.nom;
  formData.value.locationEvent.postalCode = suggestion.postalCode; 
  
  citySuggestions.value = [];
};

// Fonction pour obtenir les suggestions de code postal
const getPostalCodeSuggestions = async () => {
  if (formData.value.locationEvent.postalCode.length >= 1) {
    try {
      const response = await axios.get(`https://geo.api.gouv.fr/communes?codePostal=${formData.value.locationEvent.postalCode}&fields=nom,codesPostaux&limit=5`);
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
  formData.value.locationEvent.postalCode = suggestion.postalCode;
  formData.value.locationEvent.city = suggestion.city;

  // Réinitialiser les suggestions après sélection
  postalCodeSuggestions.value = [];
};

  const handleSubmit  = () => {
    submitLocationEventForm(() => {
      emit('goToNext');
    });
  };
</script>