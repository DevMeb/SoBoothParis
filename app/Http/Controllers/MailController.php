<?php

namespace App\Http\Controllers;

use App\Http\Requests\DevisParticulierRequest;
use App\Models\DevisParticulier;
use App\Models\DevisPro;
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
     * Envoyer le devis pro par email à l'admin
     *
     * @param int $id
     * @return JsonResponse
     */
    public function sendMailPro(int $id): JsonResponse
    {
        try {

            $devisPro = DevisPro::findOrFail($id); // Renvoie une 404 si non trouvé

            $email = $devisPro->email;
            $name = $devisPro->first_name;
            $date = $devisPro->event_date;

            $this->mailService->sendMailRecapClient($email, $name, $date);
            $this->mailService->sendRecapEmailPro($devisPro->toArray());

            // Retourner une réponse JSON en cas de succès
            return response()->json([
                'success' => true,
                'message' => 'Email envoyé avec succès',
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
     * Envoyer le devis particulier et le mail par email à l'admin
     *
     * @param int $id
     * @return JsonResponse
     */
    public function sendMailParticulier(int $id): JsonResponse
    {
        try {

            $devisParticulier = DevisParticulier::findOrFail($id); // Renvoie une 404 si non trouvé

            $email = $devisParticulier->email;
            $name = $devisParticulier->first_name;
            $date = $devisParticulier->event_date;

            $this->mailService->sendMailRecapClient($email, $name, $date);
            $this->mailService->sendRecapEmailParticulier($devisParticulier->toArray());

            // Retourner une réponse JSON en cas de succès
            return response()->json([
                'success' => true,
                'message' => 'Email envoyé avec succès',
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
