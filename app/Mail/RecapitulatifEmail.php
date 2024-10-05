<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RecapitulatifEmail extends Mailable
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
        return $this->view('emails.recapitulatif')
                    ->subject('Récapitulatif de votre demande')
                    ->with('data', $this->data);
    }
}
