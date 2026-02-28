<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Essence>
 */
class EssenceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Liste d'essences pour des données plus réalistes que du Lorem Ipsum
        $essences = ['Teck', 'Iroko', 'Acajou', 'Ebene', 'Sapelli', 'Okoumé', 'Fraké'];

        return [
            // Sélectionne un nom au hasard dans la liste ou utilise un mot aléatoire
            'libelle' => $this->faker->randomElement($essences), 
            
            // Une petite description technique ou commerciale
            'description' => $this->faker->paragraph(2),
            
            'etat' => 1,
        ];
    }
}