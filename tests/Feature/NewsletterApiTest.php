<?php

namespace Tests\Feature;

use App\Models\Newsletter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\DonneesDevis;
use Tests\TestCase;

class NewsletterApiTest extends TestCase
{
    use DonneesDevis;
    use RefreshDatabase;

    public function test_l_inscription_a_la_newsletter_est_enregistree(): void
    {
        $this->postJson('/api/newsletter/subscribe', ['email' => 'lecteur@example.test'], $this->entetesJwt())
            ->assertOk()
            ->assertJsonPath('data.email', 'lecteur@example.test');

        $this->assertTrue(Newsletter::where('email', 'lecteur@example.test')->exists());
    }

    public function test_une_adresse_deja_inscrite_est_refusee_en_francais(): void
    {
        Newsletter::create(['email' => 'lecteur@example.test']);

        $this->postJson('/api/newsletter/subscribe', ['email' => 'lecteur@example.test'], $this->entetesJwt())
            ->assertStatus(422)
            ->assertJsonPath('errors.email.0', 'Cette adresse email est déjà inscrite.');
    }

    public function test_une_adresse_invalide_est_refusee(): void
    {
        $this->postJson('/api/newsletter/subscribe', ['email' => 'pas-un-email'], $this->entetesJwt())
            ->assertStatus(422)
            ->assertJsonPath('errors.email.0', 'Veuillez fournir une adresse email valide.');
    }
}
