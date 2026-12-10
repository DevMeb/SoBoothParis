<?php

namespace Tests\Feature;

use Firebase\JWT\JWT;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\DonneesDevis;
use Tests\TestCase;

/**
 * Le middleware api.jwt protège les routes de l'API (devis, newsletter).
 */
class JwtTest extends TestCase
{
    use DonneesDevis;
    use RefreshDatabase;

    private const URL = '/api/newsletter/subscribe';

    public function test_sans_en_tete_l_api_refuse(): void
    {
        $this->postJson(self::URL, ['email' => 'a@example.test'])
            ->assertStatus(401)
            ->assertJson(['error' => "Le token d'autorisation est requis."]);
    }

    public function test_un_jeton_mal_forme_est_refuse(): void
    {
        $this->postJson(self::URL, ['email' => 'a@example.test'], ['Authorization' => 'Token abc'])
            ->assertStatus(401);

        $this->postJson(self::URL, ['email' => 'a@example.test'], ['Authorization' => 'Bearer abc.def.ghi'])
            ->assertStatus(401);
    }

    public function test_un_jeton_signe_avec_une_autre_cle_est_refuse(): void
    {
        $jeton = JWT::encode(['iat' => time(), 'exp' => time() + 3600], str_repeat('x', 48), 'HS256');

        $this->postJson(self::URL, ['email' => 'a@example.test'], $this->entetesJwt($jeton))
            ->assertStatus(401);
    }

    public function test_un_jeton_expire_est_refuse(): void
    {
        // Même secret que JwtService (lu par env() dans l'application).
        $jeton = JWT::encode(['iat' => time() - 7200, 'exp' => time() - 3600], env('JWT_SECRET'), 'HS256');

        $this->postJson(self::URL, ['email' => 'a@example.test'], $this->entetesJwt($jeton))
            ->assertStatus(401);
    }

    public function test_un_jeton_emis_par_le_site_est_accepte(): void
    {
        $this->postJson(self::URL, ['email' => 'a@example.test'], $this->entetesJwt())
            ->assertOk();
    }
}
