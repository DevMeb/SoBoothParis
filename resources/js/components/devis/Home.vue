<template>
    <!-- Afficher le formulaire de choix d'événement -->
    <FormulaireChoixEvenement v-if="step === 1" @choixEvenement="handleChoixEvenement" />

    <template v-if="isPro">
        <!-- Scénario pour professionnel -->
        <FormulaireInformation v-show="step === 2" @goToPrevious="goToPreviousStep" @goToNext="saveInformation" />

        <FormulaireEvenement v-show="step === 3" @goToPrevious="goToPreviousStep" @goToNext="saveEventDetails" />

        <FormulaireBesoin v-show="step === 4" @goToPrevious="goToPreviousStep" @sendMail="saveBesoinAndSendMail" />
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
import FormulaireInformation from './professionnel/FormulaireInformation.vue';
import FormulaireEvenement from './professionnel/FormulaireEvenement.vue';
import FormulaireBesoin from './professionnel/FormulaireBesoin.vue';

// Gestion de l'étape actuelle
const step = ref(1);
const isPro = ref(false);
const isParticulier = ref(false);

// Variables pour stocker les données du formulaire
const information = ref({});
const eventDetails = ref({});
const besoins = ref({});

// Fonction pour gérer le choix de l'événement
const handleChoixEvenement = (type) => {
   if (type === 'Professionel') {
    isPro.value = true;
    isParticulier.value = false;
  }

  if (type === 'Particulier') {
    isParticulier.value = true;
    isPro.value = false;
  }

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
  console.log("FORM 1", information.value)
  goToNextStep();
};

// Sauvegarder les détails de l'événement
const saveEventDetails = (formData) => {
  eventDetails.value = formData;
  console.log("FORM 2", eventDetails.value)
  step.value += 1; // Passer à l'étape suivante
};

const saveBesoinAndSendMail = async (formData) => {
    besoins.value = formData;
    console.log("FORM 3", eventDetails.value)

    const allDataPro = {
        information: information.value,
        eventDetails: eventDetails.value,
        besoins: besoins.value
    };

    console.log("ALL DATA PRO", allDataPro)

    try {
        await axios.post('/api/send-email', allDataPro); // Appel API pour envoyer l'email
        console.log('Email envoyé avec succès');
    } catch (error) {
        console.error('Erreur lors de l\'envoi de l\'email:', error);
    }

}


</script>