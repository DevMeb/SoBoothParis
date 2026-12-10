<?php

namespace Tests\Feature;

use App\Models\Localité;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminLocaliteTest extends TestCase
{
    use RefreshDatabase;

    private function champs(): array
    {
        return [
            'name' => 'Saint-Germain-en-Laye',
            'title1' => 'Titre 1', 'title2' => 'Titre 2', 'title3' => 'Titre 3', 'title4' => 'Titre 4',
            'text1' => 'Texte 1', 'text2' => 'Texte 2', 'text3' => 'Texte 3', 'text4' => 'Texte 4', 'text5' => 'Texte 5',
        ];
    }

    public function test_une_localite_est_creee_avec_son_image(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create());

        $this->post('/admin/localité', $this->champs() + [
            // Vrai PNG 1×1 : pas besoin de l'extension GD dans l'environnement de test.
            'image' => UploadedFile::fake()->createWithContent('saint-germain.png', base64_decode(
                'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg=='
            )),
        ])->assertRedirect(route('admin.localité.index'));

        $localite = Localité::sole();
        $this->assertSame('saint-germain-en-laye', $localite->slug);
        Storage::disk('public')->assertExists($localite->image);

        $this->get("/localité/saint-germain-en-laye-{$localite->id}")->assertOk();
    }

    public function test_une_localite_incomplete_est_refusee(): void
    {
        $this->actingAs(User::factory()->create());
        $champs = $this->champs();
        unset($champs['title1']);

        $this->from('/admin/localité/create')
            ->post('/admin/localité', $champs)
            ->assertRedirect('/admin/localité/create')
            ->assertSessionHasErrors('title1');

        $this->assertDatabaseCount('localités', 0);
    }
}
