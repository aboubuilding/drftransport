<?php

namespace App\Services;

use App\Models\Importation;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ImportationService extends BaseService
{
    public function __construct(Importation $model)
    {
        parent::__construct($model);
    }

    /**
     * Récupère la liste des importations avec les informations demandées.
     */
    public function getImportationsList(?int $directionId = null, ?int $exploitantId = null, ?int $mois = null): Collection
    {
        $query = $this->model->newQuery()
            ->with(['exploitant', 'direction'])
            // On calcule le total des produits de sciage (quantite_initiale)
            ->withSum('produitScillages as total_sciage', 'quantite_initiale')
            ->where('etat', 1);

        // Filtres
        if ($directionId) $query->where('direction_id', $directionId);
        if ($exploitantId) $query->where('exploitant_id', $exploitantId);
        if ($mois) {
            // Utilisation de whereMonth si votre colonne est castée en date, 
            // sinon on garde la logique Raw sécurisée
            $query->whereMonth('date_importation', $mois);
        }

        return $query->latest('date_importation')->get()->map(function ($import) {
            return [
                'id'                => $import->id,
                'reference'         => $import->num_reference,
                'date_importation'  => $import->date_importation,
                'origine'           => $import->origine,
                'exploitant'        => $import->exploitant ? $import->exploitant->nom_entreprise : 'N/A',
                'direction'         => $import->direction ? $import->direction->nom_prefecture : 'N/A',
                'total_sciages'     => number_format($import->total_sciage ?? 0, 2, ',', ' '),
                'etat'              => $import->etat
            ];
        });
    }

    /**
     * Enregistre ou met à jour une importation et ses produits de sciage.
     */
    public function saveImportation(array $data)
    {
        return DB::transaction(function () use ($data) {
            // 1. En-tête de l'importation
            $importation = $this->model->updateOrCreate(
                ['id' => $data['id'] ?? null],
                [
                    'num_reference'    => $data['num_reference'],
                    'date_importation' => $data['date_importation'],
                    'origine'          => $data['origine'],
                    'exploitant_id'    => $data['exploitant_id'],
                    'direction_id'     => $data['direction_id'],
                    'etat'             => $data['etat'] ?? 1,
                ]
            );

            // 2. Gestion des Produits de Sciage (Table: produit_scillages)
            // Note: On utilise le nom de la clé envoyé par le formulaire (ex: 'sciages')
            if (isset($data['sciages']) && is_array($data['sciages'])) {
                
                if (!empty($data['id'])) {
                    // On ne supprime que les sciages liés à l'IMPORTATION
                    $importation->produitScillages()->delete();
                }

                foreach ($data['sciages'] as $item) {
                    if (!empty($item['produit_id'])) {
                        $importation->produitScillages()->create([
                            'produit_id'        => $item['produit_id'],
                            'quantite_initiale' => $item['quantite'] ?? 0,
                            'etat'              => 1,
                            // On s'assure que coupe_id reste null pour une importation
                            'coupe_id'          => null 
                        ]);
                    }
                }
            }

            return $importation->load(['produitScillages.produit', 'exploitant', 'direction']);
        });
    }

    /**
     * Suppression transactionnelle
     */
    public function deleteImportation($id)
    {
        return DB::transaction(function () use ($id) {
            $importation = $this->model->findOrFail($id);
            // Suppression des sciages liés à cette importation uniquement
            $importation->produitScillages()->delete();
            return $importation->delete();
        });
    }
}