<?php

namespace App\Http\Controllers;

use App\Services\EssenceService;
use App\Http\Requests\EssenceRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class EssenceController extends BaseController
{
    /**
     * Constructeur avec injection du service.
     */
    public function __construct(EssenceService $service)
    {
        parent::__construct($service);
        // Si besoin, tu peux définir ici la relation principale
        $this->relation = 'detailCoupes';
    }

    /**
     * Affiche la liste des Essences avec le bilan d'activité.
     */
    public function index(Request $request)
    {
        $reportings = $this->service->getEssencesReporting();

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'data' => $reportings
            ]);
        }

        return view('essences.index', compact('reportings'));
    }

    /**
     * Récupère les détails d'une Essence.
     */
    public function show($id): JsonResponse
    {
        try {
            $essence = $this->service->find($id);
            return response()->json([
                'status' => 'success',
                'data' => $essence
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Essence introuvable.'
            ], 404);
        }
    }

    /**
     * Création d'une nouvelle Essence.
     */
    public function store(Request $request, ?string $formRequestClass = null): JsonResponse
    {
        return parent::store($request, EssenceRequest::class);
    }

    /**
     * Mise à jour d'une Essence existante.
     */
    public function update(Request $request, $id, ?string $formRequestClass = null): JsonResponse
    {
        return parent::update($request, $id, EssenceRequest::class);
    }

    /**
     * Mise à jour du statut (Activer/Suspendre).
     */
    public function updateStatus(Request $request, $id): JsonResponse
    {
        $request->validate([
            'etat' => 'required|in:0,1'
        ]);

        try {
            $this->service->update($id, ['etat' => $request->etat]);

            $msg = ($request->etat == 1)
                ? "L'Essence a été réactivée avec succès."
                : "L'Essence a été suspendue.";

            return response()->json([
                'status' => 'success',
                'message' => $msg
            ]);
        } catch (\Exception $e) {
            Log::error("Erreur updateStatus Essence ID $id : " . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Erreur technique lors du changement de statut.'
            ], 500);
        }
    }

    /**
     * Suppression sécurisée d'une Essence.
     */
    public function destroy($id): JsonResponse
    {
        try {
            // Vérifie les relations avant suppression
            $essence = $this->service->model
                ->withCount(['detailCoupes'])
                ->findOrFail($id);

            if ($essence->detail_coupes_count > 0) {
                return response()->json([
                    'status' => 'error',
                    'message' => "Suppression impossible : cette Essence possède des coupes enregistrées."
                ], 422);
            }

            $this->service->delete($id);

            return response()->json([
                'status' => 'success',
                'message' => "L'Essence a été supprimée définitivement."
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Essence introuvable ou erreur de suppression.'
            ], 404);
        }
    }
}