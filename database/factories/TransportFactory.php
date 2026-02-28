<?php

namespace Database\Factories;

use App\Models\Transport;
use App\Models\Autorisation;
use Illuminate\Database\Eloquent\Factories\Factory;

class TransportFactory extends Factory
{
    /**
     * Le nom du modèle correspondant.
     */
    protected $model = Transport::class;

    /**
     * Définir l'état par défaut du modèle.
     */
    public function definition(): array
    {
        return [
            // Génère une date de transport (souvent proche de la date du jour)
            'date_transport'  => $this->faker->dateTimeBetween('-1 month', '+1 month')->format('Y-m-d'),
            
            // Crée automatiquement une autorisation parente si aucune n'est fournie
            'autorisation_id' => Autorisation::factory(),
            
            // États possibles : 1 (Prévu), 2 (En cours), 3 (Livré), 0 (Annulé)
            'etat'            => $this->faker->randomElement([0, 1, 2, 3]),
            
            'created_at'      => now(),
            'updated_at'      => now(),
        ];
    }
}