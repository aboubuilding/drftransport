<?php

namespace App\Repositories\Eloquent;

use App\Models\Produit;
use App\Repositories\Interfaces\ProduitRepositoryInterface;

class ProduitRepository extends BaseRepository implements ProduitRepositoryInterface
{
    public function __construct(Produit $model)
    {
        parent::__construct($model);
    }
}