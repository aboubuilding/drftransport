<?php

namespace App\Repositories\Eloquent;

use App\Models\ProduitScillage;
use App\Repositories\Interfaces\ProduitScillageRepositoryInterface;

class ProduitScillageRepository extends BaseRepository implements ProduitScillageRepositoryInterface
{
    public function __construct(ProduitScillage $model)
    {
        parent::__construct($model);
    }
}