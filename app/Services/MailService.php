<?php

namespace App\Services;

use App\Mail\RecapitulatifEmailClient;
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

    /**
     * Envoie un email récapitulatif à l'adresse spécifiée
     *
     * @param string $name Le nom du client
     * @param string $date La date du client
     * @throws \Exception Si une erreur survient lors de l'envoi de l'email
     */
    public function sendMailRecapClient(string $mail, string $name, string $date)
    {
        Mail::to($mail)->send(new RecapitulatifEmailClient($name, $date));
    }
}
