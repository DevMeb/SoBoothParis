<?php

namespace Tests\Feature;

use App\Models\Localité;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PagesPubliquesTest extends TestCase
{
    use RefreshDatabase;

    public static function pagesPubliques(): array
    {
        return [
            'accueil' => ['/'],
            'mariage' => ['/photobooth-mariage'],
            'anniversaire' => ['/photobooth-anniversaire'],
            'entreprise' => ['/photobooth-entreprise'],
            'photobooth' => ['/location-photobooth'],
            'miroir' => ['/photobooth-miroir'],
            '360' => ['/photobooth-360'],
            'faq' => ['/faq'],
            'mentions légales' => ['/mentions-legales'],
            'confidentialité' => ['/politique-de-confidentialite'],
            'devis' => ['/devis'],
            'localités' => ['/localité'],
            'blog' => ['/blog'],
            'article 1' => ['/blog/5-astuces-experience-360-video-booth'],
            'article 2' => ['/blog/animations-photobooth-anniversaire'],
            'article 3' => ['/blog/animation-mariage-photobooth'],
            'connexion' => ['/login'],
        ];
    }

    #[DataProvider('pagesPubliques')]
    public function test_la_page_publique_repond(string $url): void
    {
        $this->get($url)->assertOk();
    }

    public function test_les_conditions_generales_redirigent_vers_le_pdf(): void
    {
        $this->get('/conditions-generales-location')
            ->assertRedirect(asset('files/conditions-generales-location.pdf'));
    }

    public function test_une_page_inconnue_affiche_la_page_404(): void
    {
        $this->get('/page-qui-n-existe-pas')
            ->assertNotFound()
            ->assertSee('Page non trouvée', false);
    }

    public function test_le_jeton_de_la_page_devis_ouvre_l_api(): void
    {
        // Parcours réel du front : le jeton rendu dans la page est accepté par l'API.
        $html = $this->get('/devis')->assertOk()->getContent();
        $this->assertSame(1, preg_match('/eyJ[\w-]+\.[\w-]+\.[\w-]+/', $html, $jeton));

        $this->postJson('/api/newsletter/subscribe', ['email' => 'jeton@example.test'], [
            'Authorization' => 'Bearer '.$jeton[0],
            'Accept' => 'application/json',
        ])->assertOk();
    }

    public function test_une_localite_existante_s_affiche(): void
    {
        $localite = Localité::create([
            'name' => 'Versailles',
            'slug' => 'versailles',
            'image' => 'localité/versailles.jpg',
            'title1' => 'Titre 1', 'title2' => 'Titre 2', 'title3' => 'Titre 3', 'title4' => 'Titre 4',
            'text1' => 'Texte 1', 'text2' => 'Texte 2', 'text3' => 'Texte 3', 'text4' => 'Texte 4', 'text5' => 'Texte 5',
        ]);

        $this->get('/localité/versailles-'.$localite->id)
            ->assertOk()
            ->assertSee('Versailles');

        $this->get('/localité')->assertOk()->assertSee('Versailles');
    }
}
