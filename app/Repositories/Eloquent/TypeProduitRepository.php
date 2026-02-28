<?php

namespace App\Repositories\Eloquent;

use App\Models\TypeProduit;
use App\Repositories\Interfaces\TypeProduitRepositoryInterface;

class TypeProduitRepository extends BaseRepository implements TypeProduitRepositoryInterface
{
    public function __construct(TypeProduit $model)
    {
        parent::__construct($model);
    }
}