<?php

namespace App\Http\Controllers;

use App\Http\Requests\DevisParticulierRequest;
use App\Http\Requests\DevisProRequest;
use App\Services\MailService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class MailController extends Controller
{
    protected $mailService;

    // Injection du MailService dans le constructeur
    public function __construct(MailService $mailService)
    {
        $this->mailService = $mailService;
    }

    /**
     * Envoyer le devis par email
     *
     * @param DevisProRequest $request
     * @return JsonResponse
     */
    public function sendMailPro(DevisProRequest $request): JsonResponse
    {
        try {
            //throw new Error('TEST ERROR MAIL');
            // Validation des données est déjà gérée dans la Request
            $validatedData = $request->validated();

            // Utilisation du service pour envoyer l'email
            $this->mailService->sendRecapEmailPro($validatedData);

            // Retourner une réponse JSON en cas de succès
            return response()->json([
                'success' => true,
                'message' => 'Devis enregistré avec succès',
                'data' => $validatedData
            ], 200); // 201 pour Created

        } catch (\Exception $e) {
            // Capture des erreurs d'envoi d'email et loguer l'erreur
            Log::error('Erreur lors de l\'envoi de l\'email : ', ['exception' => $e]);

            // Retourner une réponse d'erreur en JSON
            return response()->json([
                'success' => false,
                'message' => 'Une erreur inattendue est survenue lors de l\'envoi de mail.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Envoyer le devis par email
     *
     * @param DevisParticulierRequest $request
     * @return JsonResponse
     */
    public function sendMailParticulier(DevisParticulierRequest $request): JsonResponse
    {
        try {
            //throw new Error('TEST ERROR MAIL');
            // Validation des données est déjà gérée dans la Request
            $validatedData = $request->validated();

            // Utilisation du service pour envoyer l'email
            $this->mailService->sendRecapEmailParticulier($validatedData);

            // Retourner une réponse JSON en cas de succès
            return response()->json([
                'success' => true,
                'message' => 'Devis enregistré avec succès',
                'data' => $validatedData
            ], 200); // 201 pour Created

        } catch (\Exception $e) {
            // Capture des erreurs d'envoi d'email et loguer l'erreur
            Log::error('Erreur lors de l\'envoi de l\'email : ', ['exception' => $e]);

            // Retourner une réponse d'erreur en JSON
            return response()->json([
                'success' => false,
                'message' => 'Une erreur inattendue est survenue lors de l\'envoi de mail.',
                'error' => $e->getMessage()
            ], 500);
        }
    }


}
