<?php

namespace App\Http\Controllers;

use App\Models\DevisParticulier;
use App\Models\DevisPro;
use App\Services\EnvoiMailsDevis;
use Illuminate\Http\JsonResponse;

class MailController extends Controller
{
    public function __construct(private readonly EnvoiMailsDevis $envoiMailsDevis) {}

    /**
     * Envoyer le récapitulatif du devis pro au client et à l'équipe (une seule fois).
     */
    public function sendMailPro(int $id): JsonResponse
    {
        return $this->envoyer(DevisPro::find($id));
    }

    /**
     * Envoyer le récapitulatif du devis particulier au client et à l'équipe (une seule fois).
     */
    public function sendMailParticulier(int $id): JsonResponse
    {
        return $this->envoyer(DevisParticulier::find($id));
    }

    private function envoyer(DevisPro|DevisParticulier|null $devis): JsonResponse
    {
        if ($devis === null) {
            return response()->json(['success' => false, 'message' => 'Devis introuvable.'], 404);
        }

        return match ($this->envoiMailsDevis->envoyer($devis)) {
            EnvoiMailsDevis::ENVOYE => response()->json([
                'success' => true,
                'message' => 'Email envoyé avec succès',
            ]),
            EnvoiMailsDevis::DEJA_ENVOYE => response()->json([
                'success' => false,
                'deja_envoye' => true,
                'message' => 'Les mails de ce devis ont déjà été envoyés.',
            ], 409),
            EnvoiMailsDevis::TROP_ANCIEN => response()->json([
                'success' => false,
                'message' => "Ce devis n'est plus éligible à l'envoi des mails.",
            ], 410),
            default => response()->json([
                'success' => false,
                'message' => "Une erreur inattendue est survenue lors de l'envoi de mail.",
            ], 500),
        };
    }
}
