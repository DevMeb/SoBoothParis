<?php

namespace Tests\Feature;

use App\Mail\RecapitulatifEmailClient;
use App\Mail\RecapitulatifEmailParticulier;
use App\Mail\RecapitulatifEmailPro;
use App\Models\DevisParticulier;
use App\Models\DevisPro;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Concerns\DonneesDevis;
use Tests\TestCase;

/**
 * Exigence 1 : les mails d'un devis ne partent qu'une seule fois.
 */
class EnvoiUniqueTest extends TestCase
{
    use DonneesDevis;
    use RefreshDatabase;

    public static function typesDeDevis(): array
    {
        return [
            'pro' => ['devis-pro', 'devisPro', DevisPro::class, RecapitulatifEmailPro::class],
            'particulier' => ['devis-particulier', 'devisParticulier', DevisParticulier::class, RecapitulatifEmailParticulier::class],
        ];
    }

    #[DataProvider('typesDeDevis')]
    public function test_les_mails_ne_partent_qu_une_seule_fois(string $prefixe, string $donnees, string $modele, string $mailEquipe): void
    {
        Mail::fake();
        $id = $this->postJson("/api/{$prefixe}/save", $this->{$donnees}(), $this->entetesJwt())->assertCreated()->json('devis.id');

        $this->postJson("/api/{$prefixe}/send-email/{$id}", [], $this->entetesJwt())
            ->assertOk()
            ->assertJsonPath('success', true);

        Mail::assertSent(RecapitulatifEmailClient::class, 1);
        Mail::assertSent($mailEquipe, 1);
        $this->assertNotNull($modele::findOrFail($id)->mails_envoyes_at);

        // Second appel : réponse explicite, aucun nouvel envoi, pas d'erreur 500.
        $this->postJson("/api/{$prefixe}/send-email/{$id}", [], $this->entetesJwt())
            ->assertStatus(409)
            ->assertJsonPath('success', false)
            ->assertJsonPath('deja_envoye', true)
            ->assertJsonPath('message', 'Les mails de ce devis ont déjà été envoyés.');

        Mail::assertSentCount(2);
    }

    public static function typesSansMail(): array
    {
        return array_map(fn (array $type) => array_slice($type, 0, 3), self::typesDeDevis());
    }

    #[DataProvider('typesSansMail')]
    public function test_la_date_d_envoi_ne_peut_pas_etre_fournie_par_le_formulaire(string $prefixe, string $donnees, string $modele): void
    {
        Mail::fake();
        $champs = $this->{$donnees}();
        $champs['information']['mails_envoyes_at'] = '2020-01-01 00:00:00';
        $champs['mails_envoyes_at'] = '2020-01-01 00:00:00';

        $id = $this->postJson("/api/{$prefixe}/save", $champs, $this->entetesJwt())->assertCreated()->json('devis.id');

        $this->assertNull($modele::findOrFail($id)->mails_envoyes_at);
    }
}
