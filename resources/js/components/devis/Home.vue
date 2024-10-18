<template>
  <!-- Choix de l'événement -->
  <FormulaireChoixEvenement v-if="step === 1" @choixEvenement="handleChoixEvenement" />

  <!-- Scénario pour professionnel -->
  <template v-if="isPro">
    
    <FormulaireInformation v-show="step === 2" 
      :apiErrors="apiErrors" 
      @goToNext="saveInformation" 
      @goToPrevious="goToPreviousStep" 
    />
    
    <FormulaireEvenementPro v-show="step === 3" 
      :apiErrors="apiErrors" 
      @goToNext="saveEventDetails" 
      @goToPrevious="goToPreviousStep" 
    />
    
    <FormulaireBesoin
      v-show="step === 4"
      :apiErrors="apiErrors"
      :information="information" 
      :eventDetails="eventDetails" 
      :jwtToken="jwtToken" 
      @goToNext="goToNextStep" 
      @goToPrevious="goToPreviousStep" 
      @updateStep="handleUpdateStep"
    />    

    <RemerciementPro v-show="step === 5" />
  </template>
  
  <template v-if="isParticulier">
    <FormulaireEvenementParticulier 
      v-if="step === 2" 
      :apiErrors="apiErrors" 
      @goToNext="saveEventDetailsParticulier" 
      @goToPrevious="goToPreviousStep" 
    />

    <FormulaireBornes
      v-if="step === 3"
      @selectedBorneAndFormule="handleSelectedBorneAndFormule"
    />

    <FormulaireOptions
      v-if="step === 4"
      :borne="currentBorne"
      :formule="currentFormule"
      :cart="cart"
      :eventDetails="eventDetailsParticulier"
      @goToNext="goToOffreFromOptions" 
    />

    <FormulaireOffre 
      v-if="step === 5"
      :borne="currentBorne"
      :formule="currentFormule"
      :cart="cart"
      @borneAdded="handleNewBorneOffer"
      @goToNext="goToContactFromOffre"
    />

    <FormulaireContact 
      v-if="step === 6"
      :apiErrors="apiErrors"
      :cart="cart"
    />

  </template>
    
</template>

<script setup>
import { ref, computed } from 'vue';

// Importer les composants enfants
import FormulaireChoixEvenement from './FormulaireChoixEvenement.vue';
import { FormulaireInformation, FormulaireEvenementPro, FormulaireBesoin, RemerciementPro } from './professionnel';
import { FormulaireEvenementParticulier, FormulaireBornes, FormulaireOptions, FormulaireOffre, FormulaireContact } from './particulier';

const props = defineProps({
  jwtToken: String,
});

// Gestion de l'étape actuelle
const step = ref(1);
const isPro = ref(false);
const isParticulier = ref(false);
const apiErrors = ref({});
const libelleEvent = ref('');

// Pro data
const information = ref({});
const eventDetails = ref({});

//Particulier data
const eventDetailsParticulier = ref({});

const PROFESSIONNEL = 'Professionel';
const PARTICULIER = 'Particulier';

const handleChoixEvenement = (type, libelle) => {
  isPro.value = type === PROFESSIONNEL;
  isParticulier.value = type === PARTICULIER;

  libelleEvent.value = libelle
  goToNextStep();
};

const goToNextStep = () => {
    step.value += 1;
};

const goToPreviousStep = () => {
    step.value -= 1;
};

// PRO
const saveInformation = (formData) => {
  information.value = formData;
  goToNextStep();
};

const saveEventDetails = (formData) => {
  eventDetails.value = formData;
  goToNextStep();
};

const handleUpdateStep = (newStep, errors) => {
  step.value = newStep;
  apiErrors.value = errors;
};

//Particulier
const saveEventDetailsParticulier = (formData) => {
  eventDetailsParticulier.value = formData;
  goToNextStep();
};

// Cart pour contenir plusieurs bornes
const cart = ref([]); // Le cart est un tableau d'objets contenant des bornes, formules, options et packs.

// Sélectionne la borne courante
const currentBorne = computed(() => {
  return cart.value[cart.value.length - 1].borne; // La dernière borne ajoutée dans le cart.
});

// Sélectionne la formule courante
const currentFormule = computed(() => {
  return cart.value[cart.value.length - 1].formule; // La dernière formule ajoutée dans le cart.
});

const handleSelectedBorneAndFormule = (borneAndFormule) => {
  cart.value.push({
    borne: borneAndFormule.borne,
    formule: borneAndFormule.formule,
    options: [],
    packs: []
  });
  
  goToNextStep();
};

// Gérer l'ajout d'une borne dans FormulaireOffre
const handleNewBorneOffer = (newBorne) => {
  cart.value.push(newBorne); // Ajoute la nouvelle borne offerte dans le cart
  step.value = 4; // Retour à l'étape FormulaireOptions
};

const goToOffreFromOptions = (updatedCart) => {
  cart.value = updatedCart
  if (cart.value.length === 2) {
    step.value = 6
  } else {
    goToNextStep()
  }
}

const goToContactFromOffre = () => {
  goToNextStep()
}

</script>