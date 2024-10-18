<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\RecapitulatifEmail;
use Exception;

class MailController extends Controller
{
    public function sendMail(Request $request)
{
    try {
        // Validation des données
        $validatedData = $request->validate([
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
        ], [
            'required' => 'Le champ :attribute est obligatoire.',
            'email' => 'L\'email doit être valide.',
            'numeric' => 'Le champ :attribute doit être un nombre.',
            'date_format' => 'Le champ :attribute doit être une heure valide (format : HH:MM).',
            'after' => 'Le champ :attribute doit être postérieur à l\'heure de début.',
        ], [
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
        ]);

        // Envoi de l'email avec les données du formulaire
        Mail::to('mehdi-mebarki@live.fr')->send(new RecapitulatifEmail($validatedData));

        // Retourner une réponse JSON en cas de succès
        return response()->json(['message' => 'Email envoyé avec succès']);

    } catch (\Illuminate\Validation\ValidationException $e) {
        // Capture des erreurs de validation et reformattage
        $errors = $e->errors();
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

        // Retourner les erreurs formatées dans la réponse JSON
        return response()->json(['errors' => $formattedErrors], 422);

    } catch (\Exception $e) {
        // Capture des erreurs d'envoi d'email
        return response()->json(['error' => 'Une erreur est survenue lors de l\'envoi de l\'email. Veuillez réessayer plus tard.'], 500);
    }
}

}
