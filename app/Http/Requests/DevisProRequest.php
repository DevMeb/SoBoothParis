<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class DevisProRequest extends FormRequest
{
    public function authorize()
    {
        return true; // Autoriser la requête
    }

    public function rules()
    {
        return [
            'information.firstName' => 'required|string|max:255',
            'information.lastName' => 'required|string|max:255',
            'information.email' => 'required|email|max:255',
            'information.phone' => 'required|string|max:15',
            'information.institutionName' => 'required|string|max:255',
            'information.role' => 'required|string|max:255',

            'eventDetails.eventLocation' => 'required|string|max:255',
            'eventDetails.eventDate' => 'required|date',
            'eventDetails.address' => 'required|string|max:255',
            'eventDetails.city' => 'required|string|max:255',
            'eventDetails.postalCode' => 'required|string|max:10',
            'eventDetails.guestsNumber' => 'required|integer|min:1',
            'eventDetails.eventType' => 'required|string|max:255',
            'eventDetails.startTime' => 'required|date_format:H:i',
            'eventDetails.endTime' => 'required|date_format:H:i|after:eventDetails.startTime',

            'besoins.service' => 'required|string',
            'besoins.objective' => 'required|string',
            'besoins.budget' => 'required|numeric',
            'besoins.format' => 'required|string',
            'besoins.specialRequest' => 'nullable|string',
        ];
    }

    public function messages()
    {
        return [
            'required' => 'Le champ :attribute est obligatoire.',
            'email' => 'L\'email doit être valide.',
            'numeric' => 'Le champ :attribute doit être un nombre.',
            'date_format' => 'Le champ :attribute doit être une heure valide (format : HH:MM).',
            'after' => 'Le champ :attribute doit être postérieur à l\'heure de début.',
        ];
    }

    public function attributes()
    {
        return [
            'information.firstName' => 'prénom',
            'information.lastName' => 'nom',
            'information.email' => 'adresse e-mail',
            'information.phone' => 'numéro de téléphone',
            'information.institutionName' => 'nom de l\'établissement',
            'information.role' => 'fonction dans l\'établissement',

            'eventDetails.eventLocation' => 'lieu de l\'événement',
            'eventDetails.eventDate' => 'date de l\'événement',
            'eventDetails.address' => 'adresse',
            'eventDetails.city' => 'ville',
            'eventDetails.postalCode' => 'code postal',
            'eventDetails.guestsNumber' => 'nombre d\'invités',
            'eventDetails.eventType' => 'type d\'événement',
            'eventDetails.startTime' => 'heure de début',
            'eventDetails.endTime' => 'heure de fin',

            'besoins.service' => 'prestation souhaitée',
            'besoins.objective' => 'objectif de l\'animation',
            'besoins.budget' => 'budget',
            'besoins.format' => 'format souhaité',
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
