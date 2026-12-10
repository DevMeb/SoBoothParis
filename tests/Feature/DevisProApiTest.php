<?php

namespace Tests\Feature;

use App\Mail\RecapitulatifEmailClient;
use App\Mail\RecapitulatifEmailPro;
use App\Models\DevisPro;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\Concerns\DonneesDevis;
use Tests\TestCase;

class DevisProApiTest extends TestCase
{
    use DonneesDevis;
    use RefreshDatabase;

    public function test_le_devis_pro_est_enregistre(): void
    {
        $this->postJson('/api/devis-pro/save', $this->devisPro(), $this->entetesJwt())
            ->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('devis.institution_name', 'ACME');

        $this->assertSame('pro@example.test', DevisPro::sole()->email);
    }

    public function test_l_heure_de_fin_doit_suivre_l_heure_de_debut(): void
    {
        $donnees = $this->devisPro(['eventDetails' => ['startTime' => '18:00', 'endTime' => '09:00']]);

        $this->postJson('/api/devis-pro/save', $donnees, $this->entetesJwt())
            ->assertStatus(422)
            ->assertJsonPath('errors.eventDetails.endTime.0', "Le champ heure de fin doit être postérieur à l'heure de début.");

        $this->assertDatabaseCount('devis_pro', 0);
    }

    public function test_l_envoi_du_devis_pro_part_au_client_et_a_l_equipe(): void
    {
        Mail::fake();
        $id = $this->postJson('/api/devis-pro/save', $this->devisPro(), $this->entetesJwt())
            ->json('devis.id');

        $this->postJson("/api/devis-pro/send-email/{$id}", [], $this->entetesJwt())
            ->assertOk()
            ->assertJsonPath('success', true);

        Mail::assertSent(RecapitulatifEmailClient::class, fn ($mail) => $mail->hasTo('pro@example.test'));
        Mail::assertSent(RecapitulatifEmailPro::class, fn ($mail) => $mail->hasTo('admin@example.test'));
    }
}
