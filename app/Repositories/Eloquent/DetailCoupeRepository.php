<?php

namespace App\Repositories\Eloquent;

use App\Models\DetailCoupe;
use App\Repositories\Interfaces\DetailCoupeRepositoryInterface;

class DetailCoupeRepository extends BaseRepository implements DetailCoupeRepositoryInterface
{
    public function __construct(DetailCoupe $model)
    {
        parent::__construct($model);
    }
}