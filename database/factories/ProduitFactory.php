<?php

namespace Database\Factories;

use App\Models\Produit;
use App\Models\TypeProduit;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProduitFactory extends Factory
{
    protected $model = Produit::class;

    public function definition(): array
    {
        $essences = ['Teck', 'Iroko', 'Acajou', 'Samba', 'Eucalyptus', 'Ebène'];
        $produits = ['Grumes', 'Planches', 'Chevrons', 'Madriers', 'Charbon de bois'];

        return [
            'libelle' => $this->faker->randomElement($essences) . ' - ' . $this->faker->randomElement($produits),
            'description' => $this->faker->sentence(10),
            
            // Crée automatiquement un TypeProduit s'il n'est pas fourni
            'type_produit_id' => TypeProduit::factory(), 
            
            // Utilisation des constantes définies dans le modèle Produit
            'forme_id' => $this->faker->numberBetween(1, 5),
            'sous_categorie_id' => $this->faker->numberBetween(1, 3),
            
            // Nature : 1 (Rouge) ou 2 (Blanc) comme défini précédemment
            'nature_id' => $this->faker->randomElement([Produit::NATURE_ROUGE, Produit::NATURE_BLANC]),
            
            // Autorisation : 1 (Coupe) ou 2 (Importation)
            'type_autorisation' => $this->faker->randomElement([Produit::AUTORISATION_COUPE, Produit::AUTORISATION_IMPORTATION]),
            
            'etat' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    /**
     * État spécifique pour les produits inactifs
     */
    public function inactif(): static
    {
        return $this->state(fn (array $attributes) => [
            'etat' => 0,
        ]);
    }
}