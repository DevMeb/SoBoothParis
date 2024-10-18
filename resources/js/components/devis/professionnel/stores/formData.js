import { defineStore } from 'pinia'
import { ref } from 'vue'

export const useFormDataPro = defineStore('formDataPro', () => {
    
    const formData = ref(
        {
            information: {
                firstName: '',
                lastName: '',
                email: '',
                phone: '',
                institutionName: '',
                role: ''
            },
            eventDetails: {
                eventLocation: '',
                eventDate: '',
                address: '',
                city: '',
                postalCode: '',
                guestsNumber: '',
                eventType: '',
                startTime: '',
                endTime: ''
            },
            besoins: {
                service: '',
                objective: '',
                budget: '',
                format: '',
                specialRequest: ''
            }
        }
    )

    const errors = ref({});
    const apiErrors = ref({});
    const loadingSendMail = ref(false);
    const errorSendMail = ref(false);

    // Validation des champs du formulaire
    const validateInformationForm  = () => {
        errors.value = {}; // Réinitialiser les erreurs

        const { firstName, lastName, email, phone, institutionName, role } = formData.value.information;

        if (!firstName) errors.value.firstName = 'Le prénom est requis.';
        if (!lastName) errors.value.lastName = 'Le nom est requis.';
        if (!email) {
        errors.value.email = "L'email est requis.";
        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        errors.value.email = 'L\'email est invalide.';
        }
        if (!phone) errors.value.phone = 'Le numéro de téléphone est requis.';
        if (!institutionName) errors.value.institutionName = "Le nom de l'établissement est requis.";
        if (!role) errors.value.role = 'La fonction est requise.';

        // Retourner `true` si le formulaire est valide, sinon `false`
        return Object.keys(errors.value).length === 0;
    };

    // Soumettre les données (gérer l'envoi ou traitement)
    const submitInformationForm = (callback) => {
        if (validateInformationForm()) {
          if (callback) callback();
        }
    };

    // Validation des champs du deuxième formulaire (eventDetails)
    const validateEventDetailsForm = () => {
        errors.value = {}; // Réinitialiser les erreurs

        const { eventLocation, eventDate, address, city, postalCode, guestsNumber, eventType, startTime, endTime } = formData.value.eventDetails;

        if (!eventLocation) errors.value.eventLocation = 'Le lieu de l\'événement est requis.';
        if (!eventDate) errors.value.eventDate = 'La date de l\'événement est requise.';
        if (!address) errors.value.address = 'L\'adresse est requise.';
        if (!city) errors.value.city = 'La ville est requise.';
        if (!postalCode) errors.value.postalCode = 'Le code postal est requis.';
        if (!guestsNumber) errors.value.guestsNumber = 'Le nombre d\'invités est requis.';
        if (!eventType) errors.value.eventType = 'Le type d\'événement est requis.';
        if (!startTime) errors.value.startTime = 'L\'heure de début est requise.';
        if (!endTime) errors.value.endTime = 'L\'heure de fin est requise.';

        if (startTime && endTime) {
        const start = new Date(`1970-01-01T${startTime}:00`);
        const end = new Date(`1970-01-01T${endTime}:00`);

        if (start >= end) {
            errors.value.endTime = 'L\'heure de fin doit être postérieure à l\'heure de début.';
            errors.value.startTime = 'L\'heure de début doit être antérieure à l\'heure de fin.';
        }
        }

        return Object.keys(errors.value).length === 0;
    };

    // Soumission du deuxième formulaire (eventDetails)
    const submitEventDetailsForm = (callback) => {
        if (validateEventDetailsForm()) {
        if (callback) callback();
        }
    };

    // Validation des champs du troisième formulaire (besoin)
    const validateBesoinForm = () => {
        errors.value = {}; // Réinitialiser les erreurs

        const { service, objective, budget, format } = formData.value.besoins;

        if (!service) errors.value.service = 'La prestation est requise.';
        if (!objective) errors.value.objective = 'L\'objectif est requis.';
        if (!budget) errors.value.budget = 'Le budget est requis.';
        if (!format) errors.value.format = 'Le format est requis.';

        // Retourner `true` si le formulaire est valide, sinon `false`
        return Object.keys(errors.value).length === 0;
    };

    // Soumission du troisième formulaire (eventDetails)
    const submitBesoinForm = async (jwtToken) => {
        apiErrors.value = {}
        
        if (validateBesoinForm()) {
            loadingSendMail.value = true;

            const allDataPro = {
                information: formData.value.information,
                eventDetails: formData.value.eventDetails,
            };

            try {
                // Envoyer les données du formulaire via une requête API
                await axios.post('/api/send-email', allDataPro, {
                    headers: {
                        Authorization: `Bearer ${jwtToken}`,
                    },
                });

                // Retourner `true` si tout s'est bien passé
                return true;
            } catch (error) {
                // Gérer les erreurs d'envoi de l'API
                errorSendMail.value = error.response?.data?.error;
                const errorsApi = error.response?.data?.errors || {};

                console.log('ERREUR ENVOI MMAIL', errorSendMail.value)
                console.log('ERREUR API', errorsApi)
    
                // Assigner directement les erreurs à leurs catégories respectives
                apiErrors.value = {
                    information: errorsApi.information || {},
                    eventDetails: errorsApi.eventDetails || {},
                    besoins: errorsApi.besoins || {},
                };
    
                // Déterminer le step à retourner selon les erreurs présentes
                if (Object.keys(apiErrors.value.information).length > 0) {
                    console.log('API ERRORS - Information', apiErrors.value.information);
                    return { newStep: 2 };
                } else if (Object.keys(apiErrors.value.eventDetails).length > 0) {
                    console.log('API ERRORS - Event Details', apiErrors.value.eventDetails);
                    return { newStep: 3 };
                } else if (Object.keys(apiErrors.value.besoins).length > 0) {
                    console.log('API ERRORS - Besoins', apiErrors.value.besoins);
                    return { newStep: 4 };
                }
            } finally {
                loadingSendMail.value = false;
            }
        }
    };

    return {
        formData,
        errors,
        apiErrors,
        loadingSendMail,
        errorSendMail,
        submitInformationForm,
        submitEventDetailsForm,
        submitBesoinForm,
    }
})