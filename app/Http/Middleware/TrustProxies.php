<?php

namespace App\Http\Middleware;

use Illuminate\Http\Middleware\TrustProxies as Middleware;
use Illuminate\Http\Request;

class TrustProxies extends Middleware
{
    /**
     * The trusted proxies for this application.
     *
     * PHP-FPM n'est joignable que par le nginx du site, lui-même derrière le proxy
     * partagé du VPS (X-Forwarded-For $proxy_add_x_forwarded_for). Faire confiance
     * à l'émetteur direct donne l'IP réelle du visiteur (la plus à droite ajoutée par
     * le proxy) : indispensable pour les limites de débit par visiteur.
     *
     * @var array<int, string>|string|null
     */
    protected $proxies = '*';

    /**
     * The headers that should be used to detect proxies.
     *
     * @var int
     */
    protected $headers =
        Request::HEADER_X_FORWARDED_FOR |
        Request::HEADER_X_FORWARDED_HOST |
        Request::HEADER_X_FORWARDED_PORT |
        Request::HEADER_X_FORWARDED_PROTO |
        Request::HEADER_X_FORWARDED_AWS_ELB;
}
