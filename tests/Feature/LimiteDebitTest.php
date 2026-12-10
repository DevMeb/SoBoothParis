<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\Concerns\DonneesDevis;
use Tests\TestCase;

/**
 * Exigence 3 : limites de débit sur save et send-email (par IP réelle, plus un plafond global).
 */
class LimiteDebitTest extends TestCase
{
    use DonneesDevis;
    use RefreshDatabase;

    private const MESSAGE_429 = 'Trop de demandes. Merci de réessayer dans quelques minutes.';

    private function depuis(string $ip): static
    {
        return $this->withServerVariables(['REMOTE_ADDR' => $ip]);
    }

    public function test_save_est_limite_a_5_par_minute_et_par_ip(): void
    {
        // Des devis invalides : rien n'est écrit, mais chaque appel compte.
        foreach (range(1, 5) as $_) {
            $this->depuis('203.0.113.10')->postJson('/api/devis-pro/save', [], $this->entetesJwt())->assertStatus(422);
        }

        $this->depuis('203.0.113.10')->postJson('/api/devis-particulier/save', [], $this->entetesJwt())
            ->assertStatus(429)
            ->assertHeader('Retry-After')
            ->assertJsonPath('message', self::MESSAGE_429);

        // Un autre visiteur n'est pas bloqué.
        $this->depuis('203.0.113.11')->postJson('/api/devis-pro/save', $this->devisPro(), $this->entetesJwt())->assertCreated();

        // La limite se libère après une minute.
        $this->travel(61)->seconds();
        $this->depuis('203.0.113.10')->postJson('/api/devis-pro/save', $this->devisPro(), $this->entetesJwt())->assertCreated();
    }

    public function test_save_est_limite_a_20_par_jour_et_par_ip(): void
    {
        foreach (range(1, 20) as $i) {
            if ($i % 5 === 1 && $i > 1) {
                $this->travel(61)->seconds();
            }
            $this->depuis('203.0.113.20')->postJson('/api/devis-pro/save', [], $this->entetesJwt())->assertStatus(422);
        }

        $this->travel(61)->seconds();
        $this->depuis('203.0.113.20')->postJson('/api/devis-pro/save', [], $this->entetesJwt())->assertStatus(429);
    }

    public function test_send_email_est_limite_a_5_par_heure_et_par_ip(): void
    {
        Mail::fake();

        foreach (range(1, 5) as $_) {
            $this->depuis('203.0.113.30')->postJson('/api/devis-pro/send-email/999999', [], $this->entetesJwt())->assertNotFound();
        }

        $this->depuis('203.0.113.30')->postJson('/api/devis-particulier/send-email/999999', [], $this->entetesJwt())
            ->assertStatus(429)
            ->assertJsonPath('message', self::MESSAGE_429);

        $this->depuis('203.0.113.31')->postJson('/api/devis-pro/send-email/999999', [], $this->entetesJwt())->assertNotFound();
    }

    public function test_send_email_a_un_plafond_global_de_30_par_heure(): void
    {
        Mail::fake();

        // 30 appels répartis sur 10 IP différentes (3 chacune, sous la limite par IP).
        foreach (range(1, 30) as $i) {
            $ip = '198.51.100.'.intdiv($i - 1, 3);
            $this->depuis($ip)->postJson('/api/devis-pro/send-email/999999', [], $this->entetesJwt())->assertNotFound();
        }

        // Le 31e, depuis une IP encore jamais vue, est refusé.
        $this->depuis('198.51.100.200')->postJson('/api/devis-pro/send-email/999999', [], $this->entetesJwt())
            ->assertStatus(429);
    }

    public function test_le_parcours_normal_n_est_pas_gene(): void
    {
        Mail::fake();

        foreach (['devis-pro' => 'devisPro', 'devis-particulier' => 'devisParticulier'] as $prefixe => $donnees) {
            $id = $this->depuis('203.0.113.40')->postJson("/api/{$prefixe}/save", $this->{$donnees}(), $this->entetesJwt())
                ->assertCreated()->json('devis.id');
            $this->depuis('203.0.113.40')->postJson("/api/{$prefixe}/send-email/{$id}", [], $this->entetesJwt())->assertOk();
        }

        Mail::assertSentCount(4);
    }
}
