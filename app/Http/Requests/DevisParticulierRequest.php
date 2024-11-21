<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class DevisParticulierRequest extends FormRequest
{
    public function authorize()
    {
        return true; // Autoriser la requête
    }

    public function rules()
    {
        return [
            'eventDetails.eventDate' => 'required|date',
            'eventDetails.eventLocation' => 'required|string|max:255',
            'eventDetails.guestsNumber' => 'required|integer|min:1',
            'eventDetails.email' => 'required|email|max:255',

            'information.firstName' => 'required|string|max:255',
            'information.lastName' => 'required|string|max:255',
            'information.phone' => 'required|string|max:15',
            
            'locationEvent.roomName' => 'required|string|max:255',
            'locationEvent.address' => 'required|string|max:255',
            'locationEvent.city' => 'required|string|max:255',
            'locationEvent.postalCode' => 'required|string|max:10',
            'locationEvent.startTime' => 'required|date_format:H:i',

            'decouverte.eventType' => 'required|string|max:255',
            'decouverte.objective' => 'nullable|string|max:255',
            'decouverte.specialRequest' => 'nullable|string|max:255',


            'cart' => 'required|array',
        ];
    }

    public function messages()
    {
        return [
            'required' => 'Le champ :attribute est obligatoire.',
            'email' => 'L\'email doit être valide.',
            'date_format' => 'Le champ :attribute doit être une heure valide (format : HH:MM).',
        ];
    }

    public function attributes()
    {
        return [
            'eventDetails.eventDate' => 'date de l\'événement',
            'eventDetails.eventLocation' => 'lieu de l\'événement',
            'eventDetails.guestsNumber' => 'nombre d\'invités',
            'eventDetails.email' => 'adresse e-mail',

            'information.firstName' => 'prénom',
            'information.lastName' => 'nom',
            'information.phone' => 'numéro de téléphone',

            'locationEvent.roomName' => 'nom de la salle',
            'locationEvent.address' => 'adresse',
            'locationEvent.city' => 'city',
            'locationEvent.postalCode' => 'code postal',
            'locationEvent.startTime' => 'heure de début',
        ];
    }

    /**
     * Surcharger la méthode failedValidation pour renvoyer les erreurs formatées
     */
    protected function failedValidation(Validator $validator)
    {
        // Récupérer les erreurs de validation
        $errors = $validator->errors()->toArray();
        $formattedErrors = [];

        // Reformater les erreurs pour correspondre aux sections du formulaire
        foreach ($errors as $key => $messages) {
            $segments = explode('.', $key);
            if (count($segments) > 1) {
                $section = $segments[0]; // 'information', 'eventDetails', ou 'besoins'
                $field = $segments[1];   // 'firstName', 'eventLocation', etc.

                // Ajouter l'erreur dans la bonne section
                $formattedErrors[$section][$field] = $messages;
            }
        }

        // Lever une exception HTTP avec les erreurs formatées
        throw new HttpResponseException(response()->json([
            'success' => false,
            'errors' => $formattedErrors
        ], 422));
    }
}
