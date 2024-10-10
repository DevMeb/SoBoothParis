<template>
  <!-- Choix de l'événement -->
  <FormulaireChoixEvenement v-if="step === 1" @choixEvenement="handleChoixEvenement" />

  <!-- Scénario pour professionnel -->
  <template v-if="isPro">
    
    <FormulaireInformation v-show="step === 2" :apiErrors="apiErrors" @goToNext="saveInformation" @goToPrevious="goToPreviousStep" />
    
    <FormulaireEvenement v-show="step === 3" :apiErrors="apiErrors" @goToNext="saveEventDetails" @goToPrevious="goToPreviousStep" />
    
    <div v-show="step === 4" >
      <FormulaireBesoin
        :apiErrors="apiErrors"
        :information="information" 
        :eventDetails="eventDetails" 
        :jwtToken="jwtToken" 
        @goToNext="goToNextStep" 
        @goToPrevious="goToPreviousStep" 
        @updateStep="handleUpdateStep"
      />
    </div>
    

    <RemerciementPro v-show="step === 5" />
  </template>
  
  <template v-if="isParticulier">
      <h1>PARTICULIER</h1>
      <!-- Scénario pour particulier -->
      <!-- Composant Enfant pour particulier -->
  </template>
    
</template>

<script setup>
import { ref } from 'vue';

// Importer les composants enfants
import FormulaireChoixEvenement from './FormulaireChoixEvenement.vue';
import { FormulaireInformation, FormulaireEvenement, FormulaireBesoin, RemerciementPro } from './professionnel/index';

const props = defineProps({
  jwtToken: String,
});

// Gestion de l'étape actuelle
const step = ref(1);
const isPro = ref(false);
const isParticulier = ref(false);
const apiErrors = ref({});

// Variables pour stocker les données du formulaire
const information = ref({});
const eventDetails = ref({});


const PROFESSIONNEL = 'Professionel';
const PARTICULIER = 'Particulier';

const handleChoixEvenement = (type) => {
  isPro.value = type === PROFESSIONNEL;
  isParticulier.value = type === PARTICULIER;

  goToNextStep();
};

const goToNextStep = () => {
    step.value += 1;
};

const goToPreviousStep = () => {
    step.value -= 1;
};

// Sauvegarder les données d'information
const saveInformation = (formData) => {
  information.value = formData;
  goToNextStep();
};

// Sauvegarder les détails de l'événement
const saveEventDetails = (formData) => {
  eventDetails.value = formData;
  goToNextStep();
};

const handleUpdateStep = (newStep, errors) => {
  step.value = newStep;
  apiErrors.value = errors;
  console.log('UPDATE STEP', apiErrors.value)
};
</script>