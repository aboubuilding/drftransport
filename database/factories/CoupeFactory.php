<?php

namespace Database\Factories;

use App\Models\Exploitant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Coupe>
 */
class CoupeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // Un format de référence type "CP-2024-001"
            'num_reference' => 'CP-' . $this->faker->year() . '-' . $this->faker->unique()->numberBetween(100, 999),
            
            'date_coupe'    => $this->faker->date(),
            
            // Génère un nom de ville ou de région
            'lieu_coupe'    => $this->faker->city() . ', ' . $this->faker->state(),
            
            // Superficie entre 0.5 et 500 hectares
            'superficie'    => $this->faker->randomFloat(2, 0.5, 500),
            
            // Relations
            'exploitant_id' => Exploitant::factory(), // Crée un exploitant lié
            'direction_id'  => $this->faker->numberBetween(1, 5),
            
            // Type de coupe (ex: 1=Rase, 2=Sélective, etc.)
            'type_coupe'    => $this->faker->numberBetween(1, 3),
            
            'etat'          => 1,
        ];
    }
}