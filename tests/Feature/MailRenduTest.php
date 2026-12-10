<?php

namespace Tests\Feature;

use App\Mail\RecapitulatifEmailClient;
use App\Mail\RecapitulatifEmailParticulier;
use App\Mail\RecapitulatifEmailPro;
use App\Models\DevisParticulier;
use App\Models\DevisPro;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\DonneesDevis;
use Tests\TestCase;

/**
 * Mail::fake() ne rend pas les vues : ces tests rendent réellement les trois mails
 * (Blade, dates Carbon, panier) à partir de devis enregistrés par l'API.
 */
class MailRenduTest extends TestCase
{
    use DonneesDevis;
    use RefreshDatabase;

    public function test_le_mail_au_client_se_rend(): void
    {
        $html = (new RecapitulatifEmailClient('Jean', '2027-06-12 00:00:00'))->render();

        $this->assertStringContainsString('Jean', $html);
        $this->assertStringContainsString('12/06/2027', $html);
    }

    public function test_le_mail_du_devis_particulier_se_rend_avec_le_panier(): void
    {
        $id = $this->postJson('/api/devis-particulier/save', $this->devisParticulier(), $this->entetesJwt())->json('devis.id');

        $html = (new RecapitulatifEmailParticulier(DevisParticulier::findOrFail($id)->toArray()))->render();

        $this->assertStringContainsString('Devis PARTICULIER', $html);
        $this->assertStringContainsString('12/06/2027', $html);
        $this->assertStringContainsString('Photobooth', $html);
        $this->assertStringContainsString('Essentielle', $html);
        $this->assertStringContainsString('Pack déco', $html);
    }

    public function test_le_mail_du_devis_pro_se_rend(): void
    {
        $id = $this->postJson('/api/devis-pro/save', $this->devisPro(), $this->entetesJwt())->json('devis.id');

        $html = (new RecapitulatifEmailPro(DevisPro::findOrFail($id)->toArray()))->render();

        $this->assertStringContainsString('ACME', $html);
        $this->assertStringContainsString('Martin', $html);
    }
}
