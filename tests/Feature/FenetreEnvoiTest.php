<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Concerns\DonneesDevis;
use Tests\TestCase;

/**
 * Exigence 2 : send-email n'accepte qu'un devis créé il y a moins de 15 minutes.
 */
class FenetreEnvoiTest extends TestCase
{
    use DonneesDevis;
    use RefreshDatabase;

    public static function typesDeDevis(): array
    {
        return [
            'pro' => ['devis-pro', 'devisPro'],
            'particulier' => ['devis-particulier', 'devisParticulier'],
        ];
    }

    #[DataProvider('typesDeDevis')]
    public function test_un_devis_recent_est_envoye(string $prefixe, string $donnees): void
    {
        Mail::fake();
        $id = $this->postJson("/api/{$prefixe}/save", $this->{$donnees}(), $this->entetesJwt())->json('devis.id');

        $this->travel(14)->minutes();

        $this->postJson("/api/{$prefixe}/send-email/{$id}", [], $this->entetesJwt())->assertOk();
        Mail::assertSentCount(2);
    }

    #[DataProvider('typesDeDevis')]
    public function test_un_devis_trop_ancien_est_refuse(string $prefixe, string $donnees): void
    {
        Mail::fake();
        $id = $this->postJson("/api/{$prefixe}/save", $this->{$donnees}(), $this->entetesJwt())->json('devis.id');

        $this->travel(16)->minutes();

        $this->postJson("/api/{$prefixe}/send-email/{$id}", [], $this->entetesJwt())
            ->assertStatus(410)
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', "Ce devis n'est plus éligible à l'envoi des mails.");

        Mail::assertNothingSent();
    }
}
