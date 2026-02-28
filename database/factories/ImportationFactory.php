<?php

namespace Database\Factories;

use App\Models\Exploitant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Importation>
 */
class ImportationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // Un format de référence type "IMP-2026-AB12"
            'num_reference' => 'IMP-' . date('Y') . '-' . strtoupper($this->faker->bothify('??##')),
            
            // Stocké en string selon ta migration
            'date_importation' => $this->faker->date(),
            
            // Génère un nom de pays pour l'origine
            'origine' => $this->faker->country(),
            
            // Relations
            'exploitant_id' => Exploitant::factory(),
            'direction_id'  => $this->faker->numberBetween(1, 5),
            
            'etat' => 1,
        ];
    }
}