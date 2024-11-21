import { defineStore } from "pinia";
import { ref, computed } from "vue";
import { useCartStore } from "@/devis/particulier/stores/cart"
import { storeToRefs } from "pinia";

export const useFormDataParticulier = defineStore('formDataParticulier', () => {

    const cartStore = useCartStore()

    const {
        cart,
    } = storeToRefs(cartStore)

    const formData = ref({
        eventDetails: {
            eventDate: '2024-06-06',
            eventLocation: 'Noisy',
            guestsNumber: '100',
            email: 'mehdi-mebarki@live.fr',
        },
        information: {
            firstName: 'MEBARKI',
            lastName: 'Mehdi',
            phone: '0781219473',
        },
        locationEvent: {
            roomName: 'Test',
            address: '90 route de gournay',
            city: 'Noisy-le-grand',
            postalCode: '93160',
            startTime: '06:35', 
        },
        decouverte: {
            objective: 'Instagram',
            eventType: 'Mariage',
            specialRequest: '',
        }
    })

    const errors = ref({});
    const apiErrors = ref(false);
    const apiErrorMessage = ref(false);
    const loading = ref(false);

    const validateEvenementForm = () => {
        errors.value = {}; // Réinitialiser les erreurs

        const { eventDate, eventLocation, guestsNumber, email } = formData.value.eventDetails;

        if (!eventDate) errors.value.eventDate = 'La date de l\'événement est requise.';
        
        if (!eventLocation) errors.value.eventLocation = 'Le lieu de l\'événement est requis.';
    
        if (!guestsNumber) errors.value.guestsNumber = 'Le nombre d\'invités est requis.';
    
        if (!email) {
        errors.value.email = 'L\'email est requis.';
        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        errors.value.email = 'L\'email est invalide.';
        }
    
        return Object.keys(errors.value).length === 0;
    };

    // Soumettre les données (gérer l'envoi ou traitement)
    const submitEvenementForm = (callback) => {
        if (validateEvenementForm()) {
          if (callback) callback();
        }
    };

    // Formater la date de l'événement
    const months = ['Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'];
  
    const formattedEventDate = computed(() => {
        const [year, month, day] = formData.value.eventDetails.eventDate.split('-');
        return `${parseInt(day)} ${months[parseInt(month) - 1]} ${year}`;
    });

    const validateInformationForm = () => {
        errors.value = {}; // Réinitialiser les erreurs

        const { firstName, lastName, phone } = formData.value.information;

        if (!firstName) errors.value.firstName = 'Le prénom est requis.';
        if (!lastName) errors.value.lastName = 'Le nom est requis.';
        if (!phone) errors.value.phone = 'Le numéro de téléphone est requis.';
    
        return Object.keys(errors.value).length === 0;
    }

    // Soumettre les données (gérer l'envoi ou traitement)
    const submitInformationForm = (callback) => {
        if (validateInformationForm()) {
          if (callback) callback();
        }
    };

    const validateLocationEventForm = () => {
        errors.value = {}; // Réinitialiser les erreurs

        const { roomName, address, city, postalCode, startTime } = formData.value.locationEvent;

        if (!roomName) errors.value.roomName = 'Le nom de la salle est requis.';
        if (!address) errors.value.address = 'L\'adresse est requise.';
        if (!city) errors.value.city = 'La ville est requise.';
        if (!postalCode) errors.value.postalCode = 'Le code postal est requis.';
        if (!startTime) errors.value.startTime = 'L\'heure de début est requise.';

    
        return Object.keys(errors.value).length === 0;
    }

    const submitLocationEventForm = (callback) => {
        if (validateLocationEventForm()) {
          if (callback) callback();
        }
    };

    const validateDecouverteForm = () => {
        errors.value = {}; // Réinitialiser les erreurs

        const { eventType } = formData.value.decouverte;

        if (!eventType) errors.value.eventType = 'Le type de l\'évènement est requis.';

        return Object.keys(errors.value).length === 0;
    }

    /**
     * Récupérer les données du formulaire dans un objet
     */
    const getFormData = () => {
        return {
            eventDetails: formData.value.eventDetails,
            information: formData.value.information,
            locationEvent: formData.value.locationEvent,
            decouverte: formData.value.decouverte,
            cart: cart.value
        };
    };

    /**
     * Sauvegarder le devis dans la base de données via une API
     */
    const saveDevis = async (data, jwtToken) => {
        return await axios.post('/api/devis-particulier/save', data, {
            headers: {
                Authorization: `Bearer ${jwtToken}`,
            },
        });
    }

    /**
     * Envoyer l'email via une API
     */
    const sendEmail = async (devisId, jwtToken) => {
        await axios.post(`/api/devis-particulier/send-email/${devisId}`, {}, {
            headers: {
                Authorization: `Bearer ${jwtToken}`,
            },
        });
    };

    const submitDecouverteForm = async (jwtToken) => {
        apiErrorMessage.value = false;
    
        if (!validateDecouverteForm()) return false;
    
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

    const handleErrors = (error) => {
        const response = error.response;
    
        // Si c'est une erreur de validation des données (statut 422)
        if (response && response.status === 422) {
            apiErrorMessage.value = 'Une erreur est survenue dans la validation des champs.'
            const errorsApi = response.data?.errors || {};
    
            // Stocke les erreurs pour les afficher sous les différents champs
            apiErrors.value = {
                eventDetails: errorsApi.eventDetails || {},
                information: errorsApi.information || {},
                locationEvent: errorsApi.locationEvent || {},
                decouverte: errorsApi.decouverte || {},
            };
    
            let newStep = 6
            // Retourne l'étape correspondant au formulaire qui contient les erreurs
            if (Object.keys(apiErrors.value.information).length > 0) {
                newStep = 6
            }
            if (Object.keys(apiErrors.value.eventDetails).length > 0) {
                newStep = 7
            }
            if (Object.keys(apiErrors.value.besoins).length > 0) {
                newStep = 8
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

    return {
        formData,
        errors,
        apiErrors,
        apiErrorMessage,
        loading,
        formattedEventDate,
        submitEvenementForm,
        submitInformationForm,
        submitLocationEventForm,
        submitDecouverteForm,
    }
})