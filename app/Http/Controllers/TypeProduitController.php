<?php

namespace App\Http\Controllers;

use App\Services\TypeProduitService;
use App\Http\Requests\TypeProduitRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class TypeProduitController extends BaseController
{
    /**
     * Constructeur avec injection du service.
     */
    public function __construct(TypeProduitService $service)
    {
        parent::__construct($service);
        // Relation principale si nécessaire
        $this->relation = 'produits';
    }

    /**
     * Affiche la liste des TypeProduits avec le bilan d'activité.
     */
    public function index(Request $request)
    {
        $reportings = $this->service->getTypeProduitsReporting();

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'data' => $reportings
            ]);
        }

        return view('typesproduits.index', compact('reportings'));
    }

    /**
     * Récupère les détails d'un TypeProduit.
     */
    public function show($id): JsonResponse
    {
        try {
            $typeProduit = $this->service->find($id);
            return response()->json([
                'status' => 'success',
                'data' => $typeProduit
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Type Produit introuvable.'
            ], 404);
        }
    }

    /**
     * Création d'un nouveau TypeProduit.
     * Signature compatible PHP 8.2 avec le BaseController.
     */
    public function store(Request $request, ?string $formRequestClass = null): JsonResponse
    {
        return parent::store($request, TypeProduitRequest::class);
    }

    /**
     * Mise à jour d'un TypeProduit existant.
     * Signature compatible PHP 8.2 avec le BaseController.
     */
    public function update(Request $request, $id, ?string $formRequestClass = null): JsonResponse
    {
        return parent::update($request, $id, TypeProduitRequest::class);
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
                ? "Le TypeProduit a été réactivé avec succès."
                : "Le TypeProduit a été suspendu.";

            return response()->json([
                'status' => 'success',
                'message' => $msg
            ]);
        } catch (\Exception $e) {
            Log::error("Erreur updateStatus TypeProduit ID $id : " . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Erreur technique lors du changement de statut.'
            ], 500);
        }
    }

    /**
     * Suppression sécurisée d'un TypeProduit.
     */
    public function destroy($id): JsonResponse
    {
        try {
            // Vérifie les relations avant suppression
            $typeProduit = $this->service->model
                ->withCount(['detailCoupes'])
                ->findOrFail($id);

            if ($typeProduit->detail_coupes_count > 0) {
                return response()->json([
                    'status' => 'error',
                    'message' => "Suppression impossible : ce TypeProduit possède des coupes enregistrées."
                ], 422);
            }

            $this->service->delete($id);

            return response()->json([
                'status' => 'success',
                'message' => "Le TypeProduit a été supprimé définitivement."
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'TypeProduit introuvable ou erreur de suppression.'
            ], 404);
        }
    }
}