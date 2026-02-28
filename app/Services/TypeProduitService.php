<?php

namespace App\Services;

use App\Models\TypeProduit;
use Illuminate\Support\Collection;

class TypeProduitService extends BaseService
{
    public function __construct(TypeProduit $model)
    {
        parent::__construct($model);
    }

    /**
     * Liste tous les types de produits actifs avec les stats :
     * - nombre de produits
     * - total produit importé
     * - total produit coupé
     */
    public function getTypeProduitsReporting(): Collection
    {
        return $this->model
            ->where('etat', 1)           // <- uniquement les types actifs
            ->withCount('produits')      // nombre de produits par type
            ->with(['produits.scillages']) // charger tous les scillages des produits
            ->get()
            ->map(function($type) {
                // Total importé
                $totalImporte = $type->produits->sum(function($produit){
                    return $produit->scillages->whereNotNull('importation_id')->sum('quantite_initiale');
                });

                // Total coupé
                $totalCoupe = $type->produits->sum(function($produit){
                    return $produit->scillages->whereNotNull('coupe_id')->sum('quantite_initiale');
                });

                return [
                    'id' => $type->id,
                    'libelle' => $type->libelle,
                    'description' => $type->description,
                    'etat' => $type->etat,
                    'produits_count' => $type->produits_count,
                    'total_importe' => $totalImporte,
                    'total_coupe' => $totalCoupe,
                ];
            });
    }
}