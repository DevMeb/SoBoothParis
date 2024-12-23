<?php

namespace App\Mail;

use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RecapitulatifEmailClient extends Mailable
{
    use Queueable, SerializesModels;

    public $name;
    public $date;

    /**
     * Créer une nouvelle instance.
     *
     * @param array $data
     */
    public function __construct($name, $date)
    {
        $this->name = $name;
        $this->date = Carbon::parse($date)->format('d/m/Y');
    }

    /**
     * Construire l'email.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.recapitulatifClient')
                    ->text('emails.recapitulatifClientPlain') // Vue texte brut
                    ->subject('Votre demande a bien été prise en compte !')
                    ->with([
                        'name' => $this->name,
                        'date' => $this->date,
                    ]);
    }
}
