<?php

namespace App\Repositories\Eloquent;

use App\Models\DetailAutorisation;
use App\Repositories\Interfaces\DetailAutorisationRepositoryInterface;

class DetailAutorisationRepository extends BaseRepository implements DetailAutorisationRepositoryInterface
{
    public function __construct(DetailAutorisation $model)
    {
        parent::__construct($model);
    }
}