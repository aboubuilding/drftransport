<?php

namespace Database\Factories;

use App\Models\Coupe;
use App\Models\Essence;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\DetailCoupe>
 */
class DetailCoupeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // Relation avec la table coupes
            'coupe_id' => Coupe::factory(),
            
            // Relation avec la table essences
            'essence_id' => Essence::factory(),
            
            // Nombre de pieds (arbres) : entre 10 et 500
            'nombre_pied' => $this->faker->randomFloat(2, 10, 500),
            
            // Volume en m3 : généralement proportionnel au nombre de pieds
            'volume' => $this->faker->randomFloat(2, 50, 2000),
            
            'etat' => 1,
        ];
    }
}