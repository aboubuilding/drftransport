<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\DetailAutorisation>
 */
class DetailAutorisationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // Génère un nombre flottant (ex: 150.50) entre 10 et 1000
            'quantite_a_transporte' => $this->faker->randomFloat(2, 10, 1000),
            
            // Relations (Lien avec les autres tables)
            'autorisation_id'      => \App\Models\Autorisation::factory(),
            'coupe_id'             => $this->faker->numberBetween(1, 10),
            'importation_id'       => $this->faker->optional()->numberBetween(1, 10),
            'produit_id'           => $this->faker->numberBetween(1, 20),
            'produit_scillage_id'  => $this->faker->optional()->numberBetween(1, 10),
            
            'etat' => 1,
        ];
    }
}