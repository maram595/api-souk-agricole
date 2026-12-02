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
        $users = User::all();
        $produits = Produit::all();
        $regions = Region::all();

        Annonce::factory()
            ->count(20)
            ->make()
            ->each(function (Annonce $annonce) use ($users, $produits, $regions) {
                $annonce->user()->associate($users->random());
                $annonce->produit()->associate($produits->random());
                $annonce->save();

                $annonce->regions()->sync(
                    $regions->shuffle()->take(rand(1, 3))->modelKeys()
                );
            });
    }
}