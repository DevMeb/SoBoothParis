<?php

namespace App\Services;

use App\Models\DevisParticulier;
use App\Models\DevisPro;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Envoie les deux mails d'un devis (client et équipe) une seule fois, et seulement
 * pour un devis créé récemment.
 *
 * L'envoi est d'abord « réservé » par une mise à jour conditionnelle en base
 * (mails_envoyes_at encore vide et devis récent) : deux appels simultanés ne peuvent
 * pas réserver tous les deux. Si l'envoi échoue, la réservation est libérée.
 */
class EnvoiMailsDevis
{
    /** Délai, après la création du devis, pendant lequel ses mails peuvent partir. */
    public const FENETRE_MINUTES = 15;

    public const ENVOYE = 'envoye';

    public const DEJA_ENVOYE = 'deja_envoye';

    public const TROP_ANCIEN = 'trop_ancien';

    public const ECHEC = 'echec';

    public function __construct(private readonly MailService $mailService) {}

    public function envoyer(DevisPro|DevisParticulier $devis): string
    {
        $reserve = $devis->newQuery()
            ->whereKey($devis->getKey())
            ->whereNull('mails_envoyes_at')
            ->where('created_at', '>=', now()->subMinutes(self::FENETRE_MINUTES))
            ->toBase()
            ->update(['mails_envoyes_at' => now()]);

        if ($reserve !== 1) {
            return $devis->newQuery()->whereKey($devis->getKey())->whereNotNull('mails_envoyes_at')->exists()
                ? self::DEJA_ENVOYE
                : self::TROP_ANCIEN;
        }

        try {
            $this->mailService->sendMailRecapClient($devis->email, $devis->first_name, $devis->event_date);

            $devis instanceof DevisPro
                ? $this->mailService->sendRecapEmailPro($devis->toArray())
                : $this->mailService->sendRecapEmailParticulier($devis->toArray());

            return self::ENVOYE;
        } catch (Throwable $e) {
            // Libère la réservation pour permettre une nouvelle tentative.
            $devis->newQuery()->whereKey($devis->getKey())->toBase()->update(['mails_envoyes_at' => null]);

            Log::error("Échec de l'envoi des mails du devis", [
                'type' => $devis::class,
                'id' => $devis->getKey(),
                'exception' => $e,
            ]);

            return self::ECHEC;
        }
    }
}
