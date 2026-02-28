<?php

namespace App\Http\Controllers;

use App\Services\DirectionService;
use App\Http\Requests\DirectionRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class DirectionController extends BaseController
{
    /**
     * Constructeur avec injection du service.
     */
    public function __construct(DirectionService $service)
    {
        parent::__construct($service);

        // Relation principale pour vérification suppression
        $this->relation = 'coupes';
    }

    /**
     * Liste des Directions avec reporting.
     */
    public function index(Request $request)
    {
        $reportings = $this->service->getDirectionsReporting();

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'data' => $reportings
            ]);
        }

        return view('directions.index', compact('reportings'));
    }

    /**
     * Afficher une Direction.
     */
    public function show($id): JsonResponse
    {
        try {
            $direction = $this->service->find($id);

            return response()->json([
                'status' => 'success',
                'data' => $direction
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Direction introuvable.'
            ], 404);
        }
    }

    /**
     * Création d'une nouvelle Direction.
     */
    public function store(Request $request, ?string $formRequestClass = null): JsonResponse
    {
        return parent::store($request, DirectionRequest::class);
    }

    /**
     * Mise à jour d'une Direction.
     */
    public function update(Request $request, $id, ?string $formRequestClass = null): JsonResponse
    {
        return parent::update($request, $id, DirectionRequest::class);
    }

    /**
     * Mise à jour du statut (Activer / Suspendre).
     */
    public function updateStatus(Request $request, $id): JsonResponse
    {
        $request->validate([
            'etat' => 'required|in:0,1'
        ]);

        try {
            $this->service->update($id, ['etat' => $request->etat]);

            $msg = ($request->etat == 1)
                ? "La Direction a été réactivée avec succès."
                : "La Direction a été suspendue.";

            return response()->json([
                'status' => 'success',
                'message' => $msg
            ]);

        } catch (\Exception $e) {

            Log::error("Erreur updateStatus Direction ID $id : " . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Erreur technique lors du changement de statut.'
            ], 500);
        }
    }

    /**
     * Suppression sécurisée d'une Direction.
     */
    public function destroy($id): JsonResponse
    {
        try {

            // Vérifie relations avant suppression
            $direction = $this->service->model
                ->withCount(['coupes', 'importations', 'autorisations'])
                ->findOrFail($id);

            if (
                $direction->coupes_count > 0 ||
                $direction->importations_count > 0 ||
                $direction->autorisations_count > 0
            ) {
                return response()->json([
                    'status' => 'error',
                    'message' => "Suppression impossible : cette Direction possède des données liées."
                ], 422);
            }

            $this->service->delete($id);

            return response()->json([
                'status' => 'success',
                'message' => "La Direction a été supprimée définitivement."
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'status' => 'error',
                'message' => 'Direction introuvable ou erreur de suppression.'
            ], 404);
        }
    }
}