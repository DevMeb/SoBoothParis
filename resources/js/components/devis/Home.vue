<template>
  <!-- Choix de l'événement -->
  <FormulaireChoixEvenement v-if="step === 1" @choixEvenement="handleChoixEvenement" />

  <!-- Scénario pour professionnel -->
  <template v-if="isPro">
    
    <FormulaireInformation 
      v-if="step === 2" 
      @goToNext="goToNextStep" 
      @goToPrevious="goToPreviousStep"
    />
    
    <FormulaireEvenementPro 
      v-if="step === 3" 
      @goToNext="goToNextStep" 
      @goToPrevious="goToPreviousStep" 
    />
    
    <FormulaireBesoin
      v-if="step === 4"
      :jwtToken="jwtToken" 
      @goToNext="goToNextStep" 
      @goToPrevious="goToPreviousStep" 
      @updateStep="handleUpdateStep"
    />    

    <RemerciementPro v-if="step === 5" />
  </template>
  
  <template v-if="isParticulier">
    <FormulaireEvenementParticulier 
      v-if="step === 2" 
      @goToNext="goToNextStep" 
      @goToPrevious="goToPreviousStep" 
    />

    <FormulaireBornes
      v-if="step === 3"
      @goToNext="goToNextStep"
    />

    <FormulaireOptions
      v-if="step === 4"
      @goToNext="goToOffreOrContact" 
    />

    <FormulaireOffre 
      v-if="step === 5"
      @goToOptions="goToOptions"
      @goToNext="goToNextStep"
    />

    <FormulaireContact 
      v-if="step === 6"
      @goToPrevious="goToOptions" 
      @goToNext="goToNextStep"
    />

    <FormulaireLocationEvent 
      v-if="step === 7"
      @goToPrevious="goToOptions" 
      @goToNext="goToNextStep"
    />

    <FormulaireDecouverte 
      v-if="step === 8"
      :jwtToken="jwtToken" 
      @goToPrevious="goToOptions" 
      @goToNext="goToNextStep"
      @updateStep="handleUpdateStep"
    />

    <RemerciementParticulier v-if="step === 9" />

    <FormulaireDecouverte 
      v-if="step === 8"
      :jwtToken="jwtToken" 
      @goToPrevious="goToOptions" 
      @goToNext="goToNextStep"
      @updateStep="handleUpdateStep"
    />

    <RemerciementParticulier v-if="step === 9" />

  </template>
    
</template>

<script setup>
import { ref, computed } from 'vue';

// Importer les composants enfants
import FormulaireChoixEvenement from './FormulaireChoixEvenement.vue';
import { FormulaireInformation, FormulaireEvenementPro, FormulaireBesoin, RemerciementPro } from './professionnel';
import { 
  FormulaireEvenementParticulier,
  FormulaireBornes,
  FormulaireOptions,
  FormulaireOffre,
  FormulaireContact,
  FormulaireLocationEvent,
  FormulaireDecouverte,
  RemerciementParticulier,
 } from './particulier';

import { useCartStore } from '@/devis/particulier/stores/cart';
import { storeToRefs } from 'pinia';

const cartStore = useCartStore();

const { cart } = storeToRefs(cartStore);

const props = defineProps({
  jwtToken: String,
});

// Gestion de l'étape actuelle
const step = ref(1);
const isPro = ref(false);
const isParticulier = ref(false);
const libelleEvent = ref('');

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

const handleUpdateStep = (newStep) => {
  step.value = newStep;
};

const goToOptions = () => {
  step.value = 4
}

const goToOffreOrContact = () => {
  //Si j'ai deux bornes dans le cart on va vers le formulaire de contact
  if (cart.value.length === 2) {
    step.value = 6
  } else {
    //Sinon on va faire le formulaire d'offre
    step.value = 5
  }
}
</script>