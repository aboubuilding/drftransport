<?php

namespace App\Repositories\Eloquent;

use App\Models\Autorisation;
use App\Repositories\Interfaces\AutorisationRepositoryInterface;

class AutorisationRepository extends BaseRepository implements AutorisationRepositoryInterface
{
    public function __construct(Autorisation $model)
    {
        parent::__construct($model);
    }
}