<?php

namespace Database\Factories;

use App\Models\Utilisateur;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

class UtilisateurFactory extends Factory
{
    protected $model = Utilisateur::class;

    /**
     * Définir l'état par défaut du modèle.
     */
    public function definition(): array
    {
        $nom = $this->faker->lastName();
        $prenom = $this->faker->firstName();

        return [
            'nom_prenom'        => $prenom . ' ' . $nom,
            'login_utilisateur' => strtolower($prenom . '.' . $this->faker->unique()->numberBetween(10, 99)),
            'telephone'         => $this->faker->phoneNumber(),
            'mot_passe'         => Hash::make('password'), // Mot de passe par défaut sécurisé
            'role'              => $this->faker->randomElement([1, 2, 3]), 
            'etat'              => 1,
            'created_at'        => now(),
            'updated_at'        => now(),
        ];
    }

    /**
     * État spécifique pour un Administrateur.
     */
    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 1,
            'login_utilisateur' => 'admin',
        ]);
    }
}