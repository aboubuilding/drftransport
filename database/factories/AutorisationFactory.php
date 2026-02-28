<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Autorisation>
 */
class AutorisationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'num_reference' => 'REF-' . $this->faker->unique()->bothify('??-####'),
            'date_autorisation' => $this->faker->date(),
            'type_autorisation' => $this->faker->numberBetween(1, 5), // Ajuste selon tes types
            'exploitant_id' => $this->faker->numberBetween(1, 10),
            'coupe_id' => $this->faker->numberBetween(1, 10),
            'importation_id' => $this->faker->optional()->numberBetween(1, 10),
            'direction_id' => $this->faker->numberBetween(1, 5),
            'etat' => 1, // Par défaut à 1 comme dans ta migration
        ];
    }
}