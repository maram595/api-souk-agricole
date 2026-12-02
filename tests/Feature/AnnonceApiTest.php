
<?php

use App\Models\Annonce;
use App\Models\Produit;
use App\Models\Region;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

function creerAnnoncePourTest(array $attributes = []): Annonce
{
    $user = User::factory()->create();
    $produit = Produit::factory()->create();

    $annonce = Annonce::factory()->create(array_merge([
        'user_id' => $user->id,
        'produit_id' => $produit->id,
        'disponible' => true,
    ], $attributes));

    $regions = Region::factory()->count(2)->create();
    $annonce->regions()->attach($regions->modelKeys());

    return $annonce;
}

function donneesAnnonceValides(): array
{
    $produit = Produit::factory()->create();
    $regions = Region::factory()->count(2)->create();

    return [
        'produit_id' => $produit->id,
        'titre' => 'Tomates fraîches',
        'description' => 'Tomates récoltées récemment.',
        'prix' => 2.5,
        'quantite' => 100,
        'unite' => 'kg',
        'date_recolte' => '2026-12-02',
        'disponible' => true,
        'regions' => $regions->modelKeys(),
    ];
}

it('retourne les annonces avec leur structure JSON', function () {
    $annonce = creerAnnoncePourTest();

    $this->getJson('/api/annonces')
        ->assertOk()
        ->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'titre',
                    'description',
                    'prix',
                    'quantite',
                    'unite',
                    'disponible',
                    'user',
                    'produit',
                    'regions',
                ],
            ],
        ])
        ->assertJsonFragment(['id' => $annonce->id]);
});

it('filtre les annonces par produit', function () {
    $produit = Produit::factory()->create();
    $annonce = creerAnnoncePourTest([
        'produit_id' => $produit->id,
    ]);

    $this->getJson("/api/produits/{$produit->slug}/annonces")
        ->assertOk()
        ->assertJsonFragment(['id' => $annonce->id]);
});

it('refuse la création sans authentification', function () {
    $this->postJson('/api/annonces', donneesAnnonceValides())
        ->assertUnauthorized();
});

it('refuse la modification de l’annonce d’un autre utilisateur', function () {
    $annonce = creerAnnoncePourTest();

    Sanctum::actingAs(User::factory()->create());

    $this->patchJson("/api/annonces/{$annonce->id}", [
        'titre' => 'Titre modifié',
    ])->assertForbidden();
});

it('refuse une création avec des données invalides', function () {
    Sanctum::actingAs(User::factory()->create());

    $this->postJson('/api/annonces', [
        'titre' => '',
        'prix' => -5,
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors([
            'produit_id',
            'titre',
            'description',
            'prix',
            'quantite',
            'unite',
            'regions',
        ]);
});

it('crée une annonce valide avec ses régions', function () {
    $user = User::factory()->create();

    Sanctum::actingAs($user);

    $data = donneesAnnonceValides();

    $response = $this->postJson('/api/annonces', $data);

    $response->assertCreated()
        ->assertJsonPath('data.titre', 'Tomates fraîches')
        ->assertJsonPath('data.user.id', $user->id);

    $this->assertDatabaseHas('annonces', [
        'user_id' => $user->id,
        'produit_id' => $data['produit_id'],
        'titre' => 'Tomates fraîches',
    ]);

    $annonceId = $response->json('data.id');

    foreach ($data['regions'] as $regionId) {
        $this->assertDatabaseHas('annonce_region', [
            'annonce_id' => $annonceId,
            'region_id' => $regionId,
        ]);
    }
});
