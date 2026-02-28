<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Builder;

class BaseService
{
    protected $model;

    public function __construct(Model $model)
    {
        $this->model = $model;
    }

    /**
     * Récupère les entités avec le compte d'une relation (ex: nb de produits par type).
     * Très utile pour les tableaux de bord et les listes de configurations.
     */
    public function getAllWithActiveCount(string $relation, int $etat = 1): Collection
    {
        return $this->model->where('etat', $etat)
            ->withCount([$relation => function (Builder $query) use ($etat) {
                $query->where('etat', $etat);
            }])
            ->latest() 
            ->get();
    }

    /**
     * Récupérer tous les enregistrements (triés du plus récent au plus ancien)
     */
    public function all(): Collection
    {
        return $this->model->latest()->get();
    }

    /**
     * Récupérer uniquement les enregistrements actifs (etat = 1)
     */
    public function active(): Collection
    {
        return $this->model->where('etat', 1)->latest()->get();
    }

    /**
     * Trouver un enregistrement par son ID (lance une erreur 404 si non trouvé)
     */
    public function find($id): ?Model
    {
        return $this->model->findOrFail($id);
    }

    /**
     * Création d'un nouvel enregistrement (Exploitant, Produit, etc.)
     */
    public function create(array $data): Model
    {
        // On force l'état à 1 par défaut lors de la création si non précisé
        if (!isset($data['etat'])) {
            $data['etat'] = 1;
        }
        return $this->model->create($data);
    }

    /**
     * Mise à jour d'un enregistrement existant
     */
    public function update($id, array $data): Model
    {
        $record = $this->find($id);
        $record->update($data);
        return $record;
    }

    /**
     * Suppression physique de la base de données
     */
    public function delete($id): bool
    {
        $record = $this->find($id);
        return $record->delete();
    }

    /**
     * Désactivation / Archivage (etat = 0)
     * Pour les autorisations, cela peut signifier "Révoqué" ou "Rejeté"
     */
    public function archive($id): Model
    {
        return $this->update($id, ['etat' => 0]);
    }

    /**
     * Validation (etat = 2)
     * Spécifique au flux des demandes d'autorisations
     */
    public function validate($id): Model
    {
        return $this->update($id, ['etat' => 2]);
    }
}