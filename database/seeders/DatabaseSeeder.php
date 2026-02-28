<?php

namespace Database\Seeders;

use App\Models\Direction;
use App\Models\Exploitant;
use App\Models\Essence;
use App\Models\TypeProduit;
use App\Models\Utilisateur; // Assure-toi que le modèle existe ou utilise User
use App\Models\Coupe;
use App\Models\DetailCoupe;
use App\Models\Autorisation;
use App\Models\DetailAutorisation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Utilisateur Admin
        // Note: Vérifie si ton modèle est "Utilisateur" ou "User" (par défaut dans Laravel)
        Utilisateur::updateOrCreate(
            ['login_utilisateur' => 'admin'],
            [
                'nom_prenom' => 'Administrateur Système',
                'mot_passe' => Hash::make('password'),
                'role' => 1,
            ]
        );

        // 2. Directions (Préfectures du Togo)
        $nomsPrefectures = ['Lomé', 'Tsévié', 'Kpalimé', 'Atakpamé', 'Sokodé', 'Kara', 'Dapaong'];
        foreach ($nomsPrefectures as $nom) {
            Direction::firstOrCreate(['nom_prefecture' => $nom]);
        }
        $directions = Direction::all();

        // 3. Types de Produits
        $typeOeuvre = TypeProduit::firstOrCreate(['libelle' => 'Bois d\'œuvre']);
        $typeService = TypeProduit::firstOrCreate(['libelle' => 'Bois de service']);

        // 4. Essences
        $nomsEssences = ['Teck', 'Acajou', 'Iroko', 'Ebène', 'Samba', 'Fraké', 'Lingue', 'Wengé'];
        foreach ($nomsEssences as $nom) {
            Essence::firstOrCreate(['libelle' => $nom]);
        }
        $essences = Essence::all();

        // 5. Exploitants et activité liée
        Exploitant::factory()->count(10)->create()->each(function ($exploitant) use ($directions, $essences, $typeOeuvre) {
            
            // Création de 2 coupes par exploitant
            $coupes = Coupe::factory()->count(2)->create([
                'exploitant_id' => $exploitant->id,
                'direction_id' => $directions->random()->id,
            ]);

            foreach ($coupes as $coupe) {
                // On choisit 2 à 4 essences par coupe
                $essencesChoisies = $essences->random(rand(2, 4));
                
                foreach ($essencesChoisies as $essence) {
                    // Correction : Utilisation du modèle DetailCoupe (selon ta migration)
                    DetailCoupe::create([
                        'coupe_id' => $coupe->id,
                        'essence_id' => $essence->id,
                        'nombre_pied' => rand(10, 100),
                        'volume' => rand(100, 1000) / 10, // ex: 15.5
                        'etat' => 1
                    ]);
                }

                // 6. Autorisations (70% de chance d'avoir une autorisation pour une coupe)
                if (rand(1, 10) <= 7) {
                    $autorisation = Autorisation::factory()->create([
                        'type_autorisation' => 1, // Coupe locale
                        'exploitant_id' => $exploitant->id,
                        'direction_id' => $coupe->direction_id,
                        'coupe_id' => $coupe->id,
                    ]);

                    // On crée des détails d'autorisation pour chaque essence de la coupe
                    foreach ($essencesChoisies as $essence) {
                        DetailAutorisation::create([
                            // Correction : Nom du champ selon ta migration
                            'quantite_a_transporte' => rand(50, 500), 
                            'autorisation_id' => $autorisation->id,
                            'coupe_id' => $coupe->id,
                            // On lie au type de produit (Bois d'oeuvre par défaut ici)
                            'produit_id' => $typeOeuvre->id, 
                            'etat' => 1
                        ]);
                    }
                }
            }
        });
    }
}