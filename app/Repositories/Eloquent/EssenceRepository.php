<?php

namespace App\Repositories\Eloquent;

use App\Models\Essence;
use App\Repositories\Interfaces\EssenceRepositoryInterface;

class EssenceRepository extends BaseRepository implements EssenceRepositoryInterface
{
    public function __construct(Essence $model)
    {
        parent::__construct($model);
    }
}