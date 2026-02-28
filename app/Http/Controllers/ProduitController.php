<?php

namespace App\Http\Controllers;

use App\Services\ProduitService;
use App\Http\Requests\ProduitRequest;
use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class ProduitController extends BaseController
{
    /**
     * Injection du service ProduitService.
     */
    public function __construct(ProduitService $service)
    {
        parent::__construct($service);
        
        // Un produit n'a généralement pas de "lignes de détails" lui-même
        // On laisse vide ou on définit selon votre BaseController
        $this->relation = null; 
    }

    /**
     * Affiche la liste des Produits avec le reporting des flux (demandé vs autorisé).
     */
    public function index(Request $request): View
    {
        // 1. Récupération des statistiques globales par produit via le service
        // Cette méthode (créée précédemment) calcule les sommes demandées/autorisées
        $reportings = $this->service->getProduitsReporting();

        // 2. Statistiques rapides pour les compteurs en haut de page
        $stats = $this->service->getQuickStats();

        return view('produits.index', [
            'reportings' => $reportings,
            'stats'      => $stats
        ]);
    }

    /**
     * Récupère les données d'un produit pour modification.
     */
    public function show($id): JsonResponse
    {
        try {
            $produit = $this->service->find($id);

            if (!$produit) {
                return response()->json(['status' => 'error', 'message' => 'Produit introuvable'], 404);
            }

            // Un produit n'a pas besoin de charger "demande.exploitant"
            // On charge éventuellement sa catégorie si elle est dans une autre table
            // $produit->load('categorie'); 
            
            return response()->json([
                'status' => 'success',
                'produit' => $produit
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Enregistrement d'un nouveau produit dans le catalogue.
     */
    public function store(Request $request, ?string $formRequestClass = null): JsonResponse
    {
        return parent::store($request, ProduitRequest::class);
    }

    /**
     * Mise à jour des informations du produit.
     */
    public function update(Request $request, $id, ?string $formRequestClass = null): JsonResponse
    {
        return parent::update($request, $id, ProduitRequest::class);
    }

    /**
     * Suppression d'un produit.
     */
    public function destroy($id): JsonResponse
    {
        try {
            // Vérifier si le produit est utilisé avant de supprimer (logique souvent gérée dans le service)
            $this->service->delete($id);
            
            return response()->json([
                'status' => 'success',
                'message' => 'Le produit a été retiré du catalogue.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Impossible de supprimer ce produit car il est lié à des dossiers existants.'
            ], 422);
        }
    }
}