<?php

namespace Tests\Feature;

use App\Models\DevisParticulier;
use App\Models\DevisPro;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Tests\Concerns\DonneesDevis;
use Tests\TestCase;

/**
 * Exigence 4 : id inconnu en 404, aucun message d'exception renvoyé au navigateur.
 */
class EnvoiErreursTest extends TestCase
{
    use DonneesDevis;
    use RefreshDatabase;

    private const SECRET = 'detail-interne-SQLSTATE-ne-doit-pas-fuiter';

    public static function typesDeDevis(): array
    {
        return [
            'pro' => ['devis-pro', 'devisPro', DevisPro::class],
            'particulier' => ['devis-particulier', 'devisParticulier', DevisParticulier::class],
        ];
    }

    public static function prefixes(): array
    {
        return ['pro' => ['devis-pro'], 'particulier' => ['devis-particulier']];
    }

    #[DataProvider('prefixes')]
    public function test_un_devis_inconnu_repond_404(string $prefixe): void
    {
        Mail::fake();

        $this->postJson("/api/{$prefixe}/send-email/999999", [], $this->entetesJwt())
            ->assertNotFound()
            ->assertExactJson(['success' => false, 'message' => 'Devis introuvable.']);

        Mail::assertNothingSent();
    }

    #[DataProvider('typesDeDevis')]
    public function test_un_echec_d_envoi_ne_fuit_pas_et_libere_l_envoi(string $prefixe, string $donnees, string $modele): void
    {
        $id = $this->postJson("/api/{$prefixe}/save", $this->{$donnees}(), $this->entetesJwt())->json('devis.id');

        Mail::shouldReceive('to')->andThrow(new RuntimeException(self::SECRET));
        Log::spy();

        $reponse = $this->postJson("/api/{$prefixe}/send-email/{$id}", [], $this->entetesJwt())
            ->assertStatus(500)
            ->assertJsonPath('success', false)
            ->assertJsonMissingPath('error');

        $this->assertStringNotContainsString(self::SECRET, $reponse->getContent());
        Log::shouldHaveReceived('error')->once();

        // L'envoi est libéré : une nouvelle tentative reste possible.
        $this->assertNull($modele::findOrFail($id)->mails_envoyes_at);
    }

    #[DataProvider('typesDeDevis')]
    public function test_un_echec_d_enregistrement_ne_fuit_pas(string $prefixe, string $donnees, string $modele): void
    {
        $modele::creating(fn () => throw new RuntimeException(self::SECRET));
        Log::spy();

        $reponse = $this->postJson("/api/{$prefixe}/save", $this->{$donnees}(), $this->entetesJwt())
            ->assertStatus(500)
            ->assertJsonPath('success', false)
            ->assertJsonMissingPath('error');

        $this->assertStringNotContainsString(self::SECRET, $reponse->getContent());
        Log::shouldHaveReceived('error')->once();
    }
}
