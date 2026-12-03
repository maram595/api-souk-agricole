<?php

namespace Database\Seeders;

use App\Models\Annonce;
use App\Models\Produit;
use App\Models\Region;
use App\Models\User;
use Illuminate\Database\Seeder;

class SoukAgricoleSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::factory()->count(2)->create();
        $produits = Produit::factory()->count(3)->create();
        $regions = Region::factory()->count(5)->create();

        Annonce::factory()
            ->count(20)
            ->create([
                'user_id' => fn () => $users->random()->id,
                'produit_id' => fn () => $produits->random()->id,
            ])
            ->each(function (Annonce $annonce) use ($regions) {
                $annonce->regions()->sync(
                    $regions->shuffle()->take(rand(1, 3))->modelKeys()
                );
            });
    }
}