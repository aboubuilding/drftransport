<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ProduitScillage>
 */
class ProduitScillageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // Quantité initiale (ex: volume ou nombre d'unités)
            'quantite_initiale' => $this->faker->randomFloat(2, 5, 500),
            
            // Relations (on utilise des IDs existants ou aléatoires pour les tests)
            'importation_id' => \App\Models\Importation::factory(),
            
            // On peut rendre l'un ou l'autre nul pour simuler la provenance
            'coupe_id' => $this->faker->optional(0.5)->numberBetween(1, 10), 
            
            'produit_id' => \App\Models\TypeProduit::factory(),
            
            'etat' => 1,
        ];
    }
}