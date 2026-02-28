<?php

namespace App\Repositories\Eloquent;

use App\Models\Coupe;
use App\Repositories\Interfaces\CoupeRepositoryInterface;

class CoupeRepository extends BaseRepository implements CoupeRepositoryInterface
{
    public function __construct(Coupe $model)
    {
        parent::__construct($model);
    }
}