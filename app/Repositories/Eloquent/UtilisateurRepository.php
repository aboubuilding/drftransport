<?php

namespace App\Repositories\Eloquent;

use App\Models\Utilisateur;
use App\Repositories\Interfaces\UtilisateurRepositoryInterface;

class UtilisateurRepository extends BaseRepository implements UtilisateurRepositoryInterface
{
    public function __construct(Utilisateur $model)
    {
        parent::__construct($model);
    }
}