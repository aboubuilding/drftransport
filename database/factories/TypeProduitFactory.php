<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TypeProduit>
 */
class TypeProduitFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // Utilise words() pour un libellé court (ex: "Bois de chauffage")
            'libelle' => ucfirst($this->faker->words(2, true)), 
            
            // Une phrase aléatoire pour la description
            'description' => $this->faker->sentence(),
            
            // Par défaut à 1 comme défini dans ta migration
            'etat' => 1,
        ];
    }
}