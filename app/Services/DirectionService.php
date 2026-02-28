<?php

namespace App\Services;

use App\Models\Direction;

class DirectionService extends BaseService
{

public function __construct(Direction $model)
    {
        parent::__construct($model);
    }

    public function getDirectionsReporting()
    {
        $directions = Direction::where('etat', 1)
            ->withCount([
                'coupes as total_coupes' => function ($query) {
                    $query->where('etat', 1);
                },
                'importations as total_importations' => function ($query) {
                    $query->where('etat', 1);
                },
                'autorisations as total_autorisations' => function ($query) {
                    $query->where('etat', 1);
                }
            ])
            ->with(['autorisations' => function ($query) {
                $query->where('etat', 1)
                      ->select('id', 'num_reference', 'direction_id');
            }])
            ->get();

        // Transformation en tableau propre
        return $directions->map(function ($direction) {
            return [
                'id' => $direction->id,
                'nom_prefecture' => $direction->nom_prefecture,
                'nom_dp' => $direction->nom_dp,
                'total_coupes' => $direction->total_coupes ?? 0,
                'total_importations' => $direction->total_importations ?? 0,
                'total_autorisations' => $direction->total_autorisations ?? 0
            ];
        })->toArray();
    }
}