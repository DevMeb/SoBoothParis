<?php

namespace Tests\Feature;

use App\Mail\RecapitulatifEmailClient;
use App\Mail\RecapitulatifEmailParticulier;
use App\Models\DevisParticulier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\Concerns\DonneesDevis;
use Tests\TestCase;

class DevisParticulierApiTest extends TestCase
{
    use DonneesDevis;
    use RefreshDatabase;

    public function test_le_devis_particulier_est_enregistre(): void
    {
        $this->postJson('/api/devis-particulier/save', $this->devisParticulier(), $this->entetesJwt())
            ->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('devis.email', 'client@example.test');

        $devis = DevisParticulier::sole();
        $this->assertSame('Jean', $devis->first_name);
        $this->assertSame('Photobooth', $devis->cart[0]['borne']['name']);
    }

    public function test_un_devis_particulier_incomplet_est_refuse(): void
    {
        $donnees = $this->devisParticulier();
        unset($donnees['information']['phone']);
        $donnees['eventDetails']['email'] = 'pas-un-email';

        $this->postJson('/api/devis-particulier/save', $donnees, $this->entetesJwt())
            ->assertStatus(422)
            ->assertJsonPath('success', false)
            // Format propre au formulaire : erreurs regroupées par section (failedValidation).
            ->assertJsonStructure(['errors' => ['information' => ['phone'], 'eventDetails' => ['email']]]);

        $this->assertDatabaseCount('devis_particuliers', 0);
    }

    public function test_l_envoi_du_devis_particulier_part_au_client_et_a_l_equipe(): void
    {
        Mail::fake();
        $id = $this->postJson('/api/devis-particulier/save', $this->devisParticulier(), $this->entetesJwt())
            ->json('devis.id');

        $this->postJson("/api/devis-particulier/send-email/{$id}", [], $this->entetesJwt())
            ->assertOk()
            ->assertJsonPath('success', true);

        Mail::assertSent(RecapitulatifEmailClient::class, fn ($mail) => $mail->hasTo('client@example.test'));
        Mail::assertSent(RecapitulatifEmailParticulier::class, fn ($mail) => $mail->hasTo('admin@example.test'));
    }

    public function test_l_envoi_pour_un_devis_inconnu_echoue(): void
    {
        Mail::fake();

        // Comportement existant figé : l'exception est attrapée par le contrôleur (500, pas 404).
        $this->postJson('/api/devis-particulier/send-email/999', [], $this->entetesJwt())
            ->assertStatus(500)
            ->assertJsonPath('success', false);

        Mail::assertNothingSent();
    }
}
