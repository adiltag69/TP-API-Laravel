<?php

namespace Database\Factories;

use App\Models\Commande;
use Illuminate\Database\Eloquent\Factories\Factory;

class CommandeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'id_client' => fake()->randomElement(\App\Models\Client::pluck('id')),
            'id_produit' => fake()->randomElement(\App\Models\Produit::pluck('id')),
            'quantite' => fake()->numberBetween(1, 20),
            'date' => fake()->date(),
        ];
    }
}
