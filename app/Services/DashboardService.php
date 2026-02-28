<?php

namespace App\Services;

use App\Models\Exploitant;
use App\Models\Coupe;
use App\Models\Importation;
use App\Models\Autorisation;
use App\Models\ProduitScillage; // Adapté à tes migrations
use App\Models\TypeProduit;
use App\Models\Direction;
use App\Models\Essence;

class DashboardService
{
    /**
     * Récupère les statistiques consolidées pour le tableau de bord.
     */
    public function getGlobalStats(): array
    {
        return [
            // --- 1. Chiffres clés (Cartes du haut) ---
            'total_exploitants'   => Exploitant::count(),
            'total_coupes'        => Coupe::count(),
            'total_importations'  => Importation::count(),
            'total_autorisations' => Autorisation::count(),
            'total_scillages'     => ProduitScillage::count(),
            'total_essences'      => Essence::count(),
            'total_directions'      => Direction::count(),
            
            // --- 2. Statistiques pour Graphiques (Volumes & Flux) ---
            'stats_provenance' => [
                'coupes'       => Coupe::where('etat', 1)->count(),
                'importations' => Importation::where('etat', 1)->count(),
            ],

            'stats_autorisations' => [
                'actives'   => Autorisation::where('etat', 1)->count(),
                'cloturees' => Autorisation::where('etat', 0)->count(),
            ],
            
            // --- 3. Listes récentes (Eager Loading pour la performance) ---
            
            // 5 dernières coupes avec leurs relations
            'recent_coupes' => Coupe::with(['exploitant', 'direction'])
                ->latest()
                ->take(5)
                ->get(),

            // 5 dernières transformations (sciage)
            'recent_scillages' => ProduitScillage::with(['importation', 'coupe'])
                ->latest()
                ->take(5)
                ->get(),

            // 5 dernières autorisations délivrées
            'recent_autorisations' => Autorisation::with(['exploitant', 'direction', 'coupe'])
                ->latest()
                ->take(5)
                ->get(),
        ];
    }
}