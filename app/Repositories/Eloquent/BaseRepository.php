<?php

namespace App\Repositories\Eloquent;

use App\Repositories\Interfaces\EloquentRepositoryInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class BaseRepository implements EloquentRepositoryInterface
{
    protected $model;

    public function __construct(Model $model)
    {
        $this->model = $model;
    }

    /**
     * Récupère uniquement les enregistrements actifs (etat = 1)
     */
    public function all(array $columns = ['*'], array $relations = []): Collection
    {
        return $this->model
            ->where('etat', 1) // On filtre pour ne pas afficher les éléments supprimés logiquement
            ->with($relations)
            ->get($columns);
    }

    public function find(int $id, array $columns = ['*'], array $relations = []): ?Model
    {
        // On utilise findOrFail pour générer une erreur 404 si l'ID n'existe pas
        return $this->model->with($relations)->findOrFail($id, $columns);
    }

    public function create(array $payload): ?Model
    {
        return $this->model->create($payload);
    }

    public function update(int $id, array $payload): bool
    {
        $model = $this->find($id);
        return $model->update($payload);
    }

    /**
     * Suppression logique : Change l'attribut etat à 0
     */
    public function delete($id): bool
    {
        $model = $this->find($id);
        
        // On passe l'état à 0 au lieu de supprimer physiquement
        return $model->update(['etat' => 0]);
    }

    /**
     * Optionnel : Pour restaurer un élément supprimé logiquement
     */
    public function restore(int $id): bool
    {
        $model = $this->model->findOrFail($id);
        return $model->update(['etat' => 1]);
    }
}