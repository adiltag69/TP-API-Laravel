<?php

namespace Database\Factories;

use App\Models\Produit;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProduitFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nom' => fake()->word(),
            'description' => fake()->sentence(),
            'lien_image' => 'https://picsum.photos/seed/'.fake()->numerify().'/150/200',
            'prix' => fake()->randomFloat(1, 5, 1200),
            'tva' => fake()->randomElement([5.5, 10, 20]),
        ];
    }
}
