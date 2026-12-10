<?php

namespace Tests\Feature;

use App\Models\Newsletter;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Concerns\DonneesDevis;
use Tests\TestCase;

class AdminAccesTest extends TestCase
{
    use DonneesDevis;
    use RefreshDatabase;

    public static function pagesAdmin(): array
    {
        return [
            'tableau de bord' => ['/admin'],
            'localités' => ['/admin/localité'],
            'nouvelle localité' => ['/admin/localité/create'],
            'devis pro' => ['/admin/devis-pro'],
            'devis particuliers' => ['/admin/devis-particulier'],
            'newsletter' => ['/admin/newsletter'],
            'export newsletter' => ['/admin/newsletter/export'],
        ];
    }

    #[DataProvider('pagesAdmin')]
    public function test_un_invite_est_renvoye_vers_la_connexion(string $url): void
    {
        $this->get($url)->assertRedirect('/login');
    }

    public function test_la_connexion_ouvre_l_administration(): void
    {
        $user = User::factory()->create(['password' => bcrypt('motdepasse')]);

        $this->post('/login', ['email' => $user->email, 'password' => 'motdepasse'])
            ->assertRedirect(route('admin.localité.index'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_un_mauvais_mot_de_passe_est_refuse(): void
    {
        $user = User::factory()->create(['password' => bcrypt('motdepasse')]);

        $this->from('/login')
            ->post('/login', ['email' => $user->email, 'password' => 'mauvais'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_les_pages_d_administration_s_affichent(): void
    {
        $idPro = $this->postJson('/api/devis-pro/save', $this->devisPro(), $this->entetesJwt())->json('devis.id');
        $idPart = $this->postJson('/api/devis-particulier/save', $this->devisParticulier(), $this->entetesJwt())->json('devis.id');

        $this->actingAs(User::factory()->create());

        $this->get('/admin')->assertRedirect(route('admin.localité.index'));
        $this->get('/admin/localité')->assertOk();
        $this->get('/admin/localité/create')->assertOk();
        $this->get('/admin/devis-pro')->assertOk()->assertSee('ACME');
        $this->get("/admin/devis-pro/{$idPro}")->assertOk()->assertSee('Détail du devis PRO');
        $this->get('/admin/devis-particulier')->assertOk()->assertSee('Dupont');
        $this->get("/admin/devis-particulier/{$idPart}")->assertOk()->assertSee('Détail du devis particulier');
        $this->get('/admin/newsletter')->assertOk();
    }

    public function test_l_export_csv_contient_les_inscrits(): void
    {
        Newsletter::create(['email' => 'lecteur@example.test']);
        $this->actingAs(User::factory()->create());

        $reponse = $this->get('/admin/newsletter/export')->assertOk();

        $this->assertStringContainsString('text/csv', $reponse->headers->get('Content-Type'));
        $this->assertStringContainsString('lecteur@example.test', $reponse->getContent());
    }

    public function test_la_deconnexion_ferme_la_session(): void
    {
        $this->actingAs(User::factory()->create());

        $this->delete('/logout')->assertRedirect(route('login'));

        $this->assertGuest();
    }
}
