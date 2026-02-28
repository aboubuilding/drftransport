<?php

namespace App\Http\Controllers;

use App\Services\AutorisationService;
use App\Models\Produit;
use App\Models\Exploitant;
use App\Models\Direction;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Log;

class AutorisationController extends BaseController
{
    /**
     * Injection du service AutorisationService.
     */
    public function __construct(AutorisationService $service)
    {
        parent::__construct($service);
        
        // Définit la relation pour les opérations génériques (ex: détails des quotas)
        $this->relation = 'details'; 
        // Définit le chemin de vue par défaut
        $this->viewPath = 'autorisations.index';
    }

    /**
     * Affiche la liste des autorisations avec les données pour les filtres.
     */
    public function index(Request $request): View
    {
        // 1. Récupération des paramètres de filtrage
        $directionId = $request->get('direction_id');
        $exploitantId = $request->get('exploitant_id');
        $statut = $request->get('statut'); // Filtre spécifique aux autorisations

        // 2. Préparation des données pour les listes déroulantes (Uniquement les actifs)
        $data['directions']  = Direction::where('etat', 1)->orderBy('nom_prefecture')->get();
        $data['exploitants'] = Exploitant::where('etat', 1)->orderBy('nom_entreprise')->get();
        $data['produits']    = Produit::where('etat', 1)->orderBy('libelle')->get();

        // 3. Récupération des autorisations via le service dédié
        // Note: Assurez-vous que getAutorisationsList existe dans votre AutorisationService
        $data['autorisations'] = $this->service->getAutorisationsList(
            $directionId ? (int)$directionId : null,
            $exploitantId ? (int)$exploitantId : null,
            $statut
        );

        // 4. Retour de la vue
        return view($this->viewPath, $data);
    }

    /**
     * Récupère les détails complets d'une autorisation (AJAX).
     */
    public function show($id): JsonResponse
    {
        try {
            // Chargement de l'autorisation avec ses relations
            $autorisation = $this->service->find($id)->load([
                'details.produit', 
                'exploitant', 
                'direction'
            ]);
            
            return response()->json([
                'status' => 'success',
                'data'   => $autorisation
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Autorisation introuvable.'
            ], 404);
        }
    }

    /**
     * Enregistre une nouvelle Autorisation.
     */
    public function store(Request $request, ?string $formRequestClass = null): JsonResponse
    {
        try {
            // Utilisation de la méthode spécifique du service pour gérer les relations (produits/quotas)
            $autorisation = $this->service->saveAutorisation($request->all());

            return response()->json([
                'status'  => 'success',
                'message' => 'L\'autorisation a été enregistrée avec succès.',
                'data'    => $autorisation
            ], 201);
        } catch (\Exception $e) {
            Log::error("Erreur ajout autorisation : " . $e->getMessage());
            return response()->json([
                'status'  => 'error',
                'message' => 'Échec de l\'enregistrement : ' . $e->getMessage()
            ], 422);
        }
    }

    /**
     * Met à jour une Autorisation existante.
     */
    public function update(Request $request, $id, ?string $formRequestClass = null): JsonResponse
    {
        try {
            $data = $request->all();
            $data['id'] = $id;

            $autorisation = $this->service->saveAutorisation($data);

            return response()->json([
                'status'  => 'success',
                'message' => 'L\'autorisation a été mise à jour avec succès.',
                'data'    => $autorisation
            ]);
        } catch (\Exception $e) {
            Log::error("Erreur modification autorisation ID $id : " . $e->getMessage());
            return response()->json([
                'status'  => 'error',
                'message' => 'Échec de la mise à jour : ' . $e->getMessage()
            ], 422);
        }
    }

    /**
     * Suppression sécurisée.
     */
    public function destroy($id): JsonResponse
    {
        try {
            $this->service->deleteAutorisation($id);
            
            return response()->json([
                'status'  => 'success',
                'message' => 'L\'autorisation a été supprimée avec succès.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Erreur lors de la suppression : ' . $e->getMessage()
            ], 422);
        }
    }
}