<?php

namespace App\Services;

use Illuminate\Support\Facades\Mail;
use App\Mail\RecapitulatifEmailPro;
use App\Mail\RecapitulatifEmailParticulier;


class MailService
{
    /**
     * Envoie un email récapitulatif à l'adresse spécifiée
     *
     * @param array $validatedData Les données validées à envoyer
     * @throws \Exception Si une erreur survient lors de l'envoi de l'email
     */
    public function sendRecapEmailPro(array $validatedData)
    {
        Mail::to(env('EMAIL_DESTINATAIRE'))->send(new RecapitulatifEmailPro($validatedData));
    }

    /**
     * Envoie un email récapitulatif à l'adresse spécifiée
     *
     * @param array $validatedData Les données validées à envoyer
     * @throws \Exception Si une erreur survient lors de l'envoi de l'email
     */
    public function sendRecapEmailParticulier(array $validatedData)
    {
        Mail::to(env('EMAIL_DESTINATAIRE'))->send(new RecapitulatifEmailParticulier($validatedData));
    }
}
