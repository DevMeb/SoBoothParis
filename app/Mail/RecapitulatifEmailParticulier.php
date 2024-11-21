<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RecapitulatifEmailParticulier extends Mailable
{
    use Queueable, SerializesModels;

    public $data;

    /**
     * Créer une nouvelle instance.
     *
     * @param array $data
     */
    public function __construct($data)
    {
        $this->data = $data;
    }

    /**
     * Construire l'email.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.recapitulatifParticulier')
                    ->subject('Demande de devis PARTICULIER :')
                    ->with('data', $this->data);
    }
}
