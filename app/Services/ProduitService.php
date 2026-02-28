<?php

namespace App\Services;

use App\Models\Produit;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ProduitService extends BaseService
{
    public function __construct(Produit $model)
    {
        parent::__construct($model);
    }

    /**
     * Récupère la liste des produits avec le volume total 
     * demandé et autorisé pour chacun.
     */
    public function getProduitsReporting(): Collection
    {
        return $this->model->newQuery()
            ->withCount(['detailDemandes', 'detailAutorisations'])
            // Somme des quantités dans les demandes
            ->withSum('detailDemandes as quantite_totale_demandee', 'quantite')
            // Somme des quantités dans les autorisations
            ->withSum('detailAutorisations as quantite_totale_autorisee', 'quantite')
            ->orderBy('type_produit_id')
            ->orderBy('libelle')
            ->get()
            ->map(function ($produit) {
                // Calcul du reliquat global (ce qui reste à autoriser au total)
                $produit->reliquat_global = ($produit->quantite_totale_demandee ?? 0) - ($produit->quantite_totale_autorisee ?? 0);
                
                // Calcul du taux de réalisation en %
                $produit->taux_consommation = $produit->quantite_totale_demandee > 0 
                    ? round(($produit->quantite_totale_autorisee / $produit->quantite_totale_demandee) * 100, 2)
                    : 0;

                return $produit;
            });
    }

    /**
     * Récupère les produits groupés par catégorie (type_produit)
     * Utile pour les menus déroulants dans les formulaires.
     */
    public function getProduitsGroupesParType(): Collection
    {
        return $this->model->all()->groupBy('type_produit');
    }

    /**
     * Statistiques rapides pour un tableau de bord
     */
    public function getQuickStats(): array
{
    return [
        'total_produits' => $this->model->count(),
        
        // Utilisation de distinct sur la colonne type_produit_id
        'categories'     => $this->model->distinct()->count('type_produit_id'),
        
        // Utilisation d'un alias "total_quantite" pour éviter l'erreur SQL
        'top_produit'    => $this->model->newQuery()
            ->withSum('detailAutorisations as total_quantite', 'quantite')
            ->orderByDesc('total_quantite') 
            ->first(),
    ];
}
}