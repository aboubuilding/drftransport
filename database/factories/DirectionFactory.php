<?php

namespace Database\Factories;

use App\Models\Direction;
use Illuminate\Database\Eloquent\Factories\Factory;

class DirectionFactory extends Factory
{
    protected $model = Direction::class;

    public function definition(): array
    {
        $prefectures = ['Golfe', 'Agoè-Nyivé', 'Zio', 'Yoto', 'Ogou', 'Tchaoudjo', 'Kozah'];

        return [
            'nom_prefecture' => $this->faker->unique()->randomElement($prefectures),
            'nom_dp'         => 'Directeur ' . $this->faker->lastName(),
            'etat'           => 1,
        ];
    }
}