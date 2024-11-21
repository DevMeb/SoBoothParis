import { defineStore } from 'pinia'
import { ref } from 'vue'

export const useFormDataPro = defineStore('formDataPro', () => {
    
    const formData = ref(
        {
            information: {
                firstName: 'Mehdi',
                lastName: 'Mebarki',
                email: 'mehdi-mebarki@live.fr',
                phone: '0781219473',
                institutionName: 'Test',
                role: 'Test'
            },
            eventDetails: {
                eventLocation: 'Test',
                eventDate: '2024-06-12',
                address: 'test',
                city: 'test',
                postalCode: '93160',
                guestsNumber: '5',
                eventType: 'Salon professionnel',
                startTime: '06:00',
                endTime: '06:30'
            },
            besoins: {
                service: 'Photobooth',
                objective: 'Divertissement',
                budget: '500',
                format: 'Impression',
                specialRequest: ''
            }
        }
    )

    const errors = ref({});
    const apiErrors = ref(false);
    const apiErrorMessage = ref(false);
    const loading = ref(false);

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

    /**
     * Récupérer les données du formulaire dans un objet
     */
    const getFormData = () => {
        return {
            information: formData.value.information,
            eventDetails: formData.value.eventDetails,
            besoins: formData.value.besoins,
        };
    };

    /**
     * Sauvegarder le devis dans la base de données via une API
     */
    const saveDevis = async (data, jwtToken) => {
        return await axios.post('/api/devis-pro/save', data, {
            headers: {
                Authorization: `Bearer ${jwtToken}`,
            },
        });
    }

    /**
     * Envoyer l'email via une API
     */
    const sendEmail = async (devisId, jwtToken) => {
        await axios.post(`/api/devis-pro/send-email/${devisId}`, {}, { // Le corps de la requête est vide ici
            headers: {
                Authorization: `Bearer ${jwtToken}`,
            },
        });
    };

    /**
     * Gérer les erreurs de l'API et les associer à la bonne catégorie
     */
    const handleErrors = (error) => {
        const response = error.response;
    
        // Si c'est une erreur de validation des données (statut 422)
        if (response && response.status === 422) {
            apiErrorMessage.value = 'Une erreur est survenue dans la validation des champs.'
            const errorsApi = response.data?.errors || {};
    
            console.log('ERREURS API', errorsApi)
            // Stocke les erreurs pour les afficher sous les différents champs
            apiErrors.value = {
                information: errorsApi.information || {},
                eventDetails: errorsApi.eventDetails || {},
                besoins: errorsApi.besoins || {},
            };
    
            let newStep = 4
            // Retourne l'étape correspondant au formulaire qui contient les erreurs
            if (Object.keys(apiErrors.value.information).length > 0) {
                newStep = 2
            }
            if (Object.keys(apiErrors.value.eventDetails).length > 0) {
                newStep = 3
            }
            if (Object.keys(apiErrors.value.besoins).length > 0) {
                newStep = 4
            }

            return { updateStep: true, newStep: newStep }
        } else if (response) {
            // Si une autre erreur de réponse HTTP est présente (ex: 500 ou autre)
            apiErrorMessage.value = response.data?.message || 'Une erreur est survenue dans le serveur.';
        } else {
            // Si l'erreur est liée au réseau ou à une absence de réponse du serveur
            apiErrorMessage.value = 'Problème de connexion réseau ou serveur injoignable';
        }

        return false;
    };
    

    const submitBesoinForm = async (jwtToken) => {
        apiErrorMessage.value = false;
    
        if (!validateBesoinForm()) return false;
    
        loading.value = true;
        const allData = getFormData();
    
        try {
            // Enregistrement du devis
            const responseDevis = await saveDevis(allData, jwtToken);

            if (responseDevis.data.success) {
                const devisId = responseDevis.data.devis.id
                await sendEmail(devisId, jwtToken);
            }
                
            return true; 
        } catch (error) {
            return handleErrors(error) 
        } finally {
            loading.value = false;
        }
    };

    return {
        formData,
        errors,
        apiErrors,
        apiErrorMessage,
        loading,
        submitInformationForm,
        submitEventDetailsForm,
        submitBesoinForm,
    }
})