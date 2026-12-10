<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\Concerns\DonneesDevis;
use Tests\TestCase;

/**
 * Derrière le proxy partagé puis le nginx du site, REMOTE_ADDR est toujours celui du
 * container nginx : la limite doit porter sur l'IP réelle (X-Forwarded-For, ajoutée à
 * droite par le proxy), sans pouvoir être contournée par un X-Forwarded-For inventé.
 */
class IpReelleTest extends TestCase
{
    use DonneesDevis;
    use RefreshDatabase;

    private const IP_NGINX_DU_SITE = '172.18.0.13';

    private function saveDepuis(string $xForwardedFor): TestResponse
    {
        return $this->withServerVariables(['REMOTE_ADDR' => self::IP_NGINX_DU_SITE])
            ->postJson('/api/devis-pro/save', [], $this->entetesJwt() + ['X-Forwarded-For' => $xForwardedFor]);
    }

    public function test_deux_visiteurs_derriere_le_proxy_ont_des_compteurs_separes(): void
    {
        foreach (range(1, 5) as $_) {
            $this->saveDepuis('192.0.2.1')->assertStatus(422);
        }
        $this->saveDepuis('192.0.2.1')->assertStatus(429);

        // Un autre visiteur réel, derrière le même nginx, n'est pas bloqué.
        $this->saveDepuis('192.0.2.2')->assertStatus(422);
    }

    public function test_un_x_forwarded_for_invente_ne_contourne_pas_la_limite(): void
    {
        // Le visiteur 192.0.2.9 envoie à chaque fois une fausse IP ; le proxy ajoute la vraie à droite.
        foreach (range(1, 5) as $i) {
            $this->saveDepuis("10.66.0.{$i}, 192.0.2.9")->assertStatus(422);
        }

        $this->saveDepuis('10.66.0.99, 192.0.2.9')->assertStatus(429);
    }
}
