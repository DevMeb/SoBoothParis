<?php

namespace App\Services;

use App\Models\Newsletter;

class NewsletterService
{
    /**
     * Inscrire un email à la newsletter.
     */
    public function subscribe(string $email): Newsletter
    {
        return Newsletter::create(['email' => $email]);
    }
}
