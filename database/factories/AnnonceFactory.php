<?php

namespace Database\Factories;

use App\Models\Produit;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AnnonceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'produit_id' => Produit::factory(),
            'titre' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'prix' => fake()->randomFloat(2, 1, 1000),
            'quantite' => fake()->randomFloat(2, 1, 500),
            'unite' => fake()->randomElement([
                'kg',
                'tonne',
                'litre',
                'unité',
            ]),
            'date_recolte' => fake()->optional()->date(),
            'disponible' => true,
        ];
    }

    public function indisponible(): static
    {
        return $this->state(fn () => [
            'disponible' => false,
        ]);
    }
}