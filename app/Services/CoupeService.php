<?php

namespace App\Services;

use App\Models\Coupe;
use App\Models\Direction;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Builder;

class CoupeService extends BaseService
{
    public function __construct(Coupe $model)
    {
        parent::__construct($model);
    }

    /**
     * Récupère la liste des directions actives.
     */
    public function getDirectionsList(): Collection
    {
        return Direction::where('etat', 1)->orderBy('nom_prefecture')->get();
    }

    /**
     * Récupère les données de reporting avec :
     * Reference, Date, Superficie, Exploitant, Direction, Type, Total Pieds, Volume Global, Total Sciages.
     */
    public function getCoupesReporting(array $filters = [])
    {
        $query = $this->model->newQuery()
            ->where('etat', 1)
            ->with([
                'exploitant:id,nom_entreprise', 
                'direction:id,nom_prefecture',
            ])
            // 1. Somme des pieds (table detail_coupes)
            ->withSum('detailCoupes as total_pieds', 'nombre_pied')
            
            // 2. Somme du volume (table detail_coupes)
            ->withSum('detailCoupes as total_volume', 'volume')
            
            // 3. Somme des produits de sciage liés (table produit_scillages)
            ->withSum('produitScillages as total_sciages', 'quantite_initiale');

        // --- FILTRES ---
        if (!empty($filters['direction_id'])) {
            $query->where('direction_id', $filters['direction_id']);
        }

        if (!empty($filters['month'])) {
            $query->whereMonth('date_coupe', date('m', strtotime($filters['month'])))
                  ->whereYear('date_coupe', date('Y', strtotime($filters['month'])));
        }

        if (!empty($filters['entreprise_name'])) {
            $query->whereHas('exploitant', function (Builder $q) use ($filters) {
                $q->where('nom_entreprise', 'like', '%' . $filters['entreprise_name'] . '%');
            });
        }

        return $query->latest('date_coupe')->get()->map(function($coupe) {
            // Mapping du type de coupe pour l'affichage
            $types = [
                1 => 'Dégagement',
                2 => 'Défrichage',
                3 => 'Coupe rase'
            ];
            $coupe->type_libelle = $types[$coupe->type_coupe] ?? 'Non défini';
            return $coupe;
        });
    }

    /**
     * Enregistre ou met à jour une coupe, ses détails d'essences et initialise le sciage.
     */
   public function saveCoupe(array $data)
{
    return DB::transaction(function () use ($data) {
        // 1. Enregistrement de la coupe
        $coupe = $this->model->updateOrCreate(
            ['id' => $data['id'] ?? null],
            [
                'num_reference' => $data['num_reference'],
                'date_coupe'    => $data['date_coupe'],
                'superficie'    => $data['superficie'] ?? 0,
                'exploitant_id' => $data['exploitant_id'],
                'direction_id'  => $data['direction_id'],
                'type_coupe'    => $data['type_coupe'],
                'lieu_coupe'    => $data['lieu_coupe'] ?? null,
                'etat'          => 1,
            ]
        );

        // 2. Gestion des lignes de détails (Essences)
        // Note: On utilise 'details' car c'est le nom envoyé par le formulaire JS
        if (isset($data['details']) && is_array($data['details'])) {
            // Suppression des anciens détails si modification (on utilise le nom de relation du modèle)
            if (!empty($data['id'])) {
                $coupe->detailCoupes()->delete();
            }

            foreach ($data['details'] as $item) {
                if (!empty($item['essence_id'])) {
                    // Utilisation du nom de relation exact : detailCoupes()
                    $coupe->detailCoupes()->create([
                        'essence_id'  => $item['essence_id'],
                        'nombre_pied' => $item['nombre_pied'] ?? 0,
                        'volume'      => $item['volume'] ?? 0,
                        'etat'        => 1
                    ]);
                }
            }
        }

        // 3. Gestion des produits de sciage
        // Note: On utilise 'sciages' car c'est le nom envoyé par le formulaire JS
        if (isset($data['sciages']) && is_array($data['sciages'])) {
            if (!empty($data['id'])) {
                $coupe->produitScillages()->delete();
            }

            foreach ($data['sciages'] as $sciage) {
                if (!empty($sciage['produit_id'])) {
                    $coupe->produitScillages()->create([
                        'produit_id'        => $sciage['produit_id'],
                        'quantite_initiale' => $sciage['quantite'] ?? 0,
                        'etat'              => 1
                    ]);
                }
            }
        }

        // Chargement des relations avec les noms exacts du modèle
        return $coupe->load(['detailCoupes', 'produitScillages']);
    });
}
    /**
     * Suppression complète d'une coupe et de ses données liées.
     */
    public function deleteCoupe($id)
    {
        return DB::transaction(function () use ($id) {
            $coupe = $this->model->findOrFail($id);
            $coupe->details()->delete(); 
            $coupe->produitScillages()->delete();
            return $coupe->delete();
        });
    }
}