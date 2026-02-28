<?php

namespace App\Repositories\Eloquent;

use App\Models\Importation;
use App\Repositories\Interfaces\ImportationRepositoryInterface;

class ImportationRepository extends BaseRepository implements ImportationRepositoryInterface
{
    public function __construct(Importation $model)
    {
        parent::__construct($model);
    }
}