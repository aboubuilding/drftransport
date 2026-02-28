<?php

namespace App\Repositories\Eloquent;

use App\Models\Direction;
use App\Repositories\Interfaces\DirectionRepositoryInterface;

class DirectionRepository extends BaseRepository implements DirectionRepositoryInterface
{
    public function __construct(Direction $model)
    {
        parent::__construct($model);
    }
}