<?php

namespace App\Services;

use App\Models\Essence;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;

class EssenceService extends BaseService
{
    public function __construct(Essence $model)
    {
        parent::__construct($model);
    }


/**
 * Récupérer les données de reporting par Essence.
 */

public function getEssencesReporting()
    {
        return Essence::select(
                'essences.id',
                'essences.libelle',
                DB::raw('COALESCE(SUM(detail_coupes.nombre_pied),0) as total_nombre_pied'),
                DB::raw('COALESCE(SUM(detail_coupes.volume),0) as total_volume')
            )
            ->leftJoin('detail_coupes', function ($join) {
                $join->on('essences.id', '=', 'detail_coupes.essence_id')
                     ->where('detail_coupes.etat', 1);
            })
            ->where('essences.etat', 1)
            ->groupBy('essences.id', 'essences.libelle')
            ->get();
    }
}