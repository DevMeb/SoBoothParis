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
      :borne="borneSelected"
      :formule="formuleSelected"
      :eventDetails="eventDetailsParticulier"
      @goToNext="goToOffer" 
    />

    <FormulaireOffre 
      v-if="step === 5"
      :cart="cart"
    />

  </template>
    
</template>

<script setup>
import { ref } from 'vue';

// Importer les composants enfants
import FormulaireChoixEvenement from './FormulaireChoixEvenement.vue';
import { FormulaireInformation, FormulaireEvenementPro, FormulaireBesoin, RemerciementPro } from './professionnel';
import { FormulaireEvenementParticulier, FormulaireBornes, FormulaireOptions, FormulaireOffre } from './particulier';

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
const borneSelected = ref({});
const formuleSelected = ref({});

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

const handleSelectedBorneAndFormule = (borneAndFormule) => {
  const { borne, formule } = borneAndFormule;

  borneSelected.value = borne;
  formuleSelected.value = formule
  
  goToNextStep();
};

const cart = ref({})
const goToOffer = (cartData) => {
  cart.value = cartData
  goToNextStep()
}

</script>