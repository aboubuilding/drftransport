<?php

namespace App\Http\Controllers;

use App\Services\ImportationService;
use App\Models\Produit;
use App\Models\Exploitant;
use App\Models\Direction;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Log;

class ImportationController extends BaseController
{
    /**
     * Injection du service ImportationService.
     */
    public function __construct(ImportationService $service)
    {
        parent::__construct($service);
        
        // Doit correspondre au nom de la relation dans le modèle Importation
        $this->relation = 'produitScillages'; 
    }

    /**
     * Affiche la liste des importations avec les données pour les filtres.
     */
    public function index(Request $request): View
    {
        // 1. Récupération des paramètres de filtrage
        $directionId = $request->get('direction_id');
        $exploitantId = $request->get('exploitant_id');
        $mois = $request->get('month');

        // 2. Préparation des données pour les listes (Select2)
        $data['directions']  = Direction::where('etat', 1)->orderBy('nom_prefecture')->get();
        $data['exploitants'] = Exploitant::where('etat', 1)->orderBy('nom_entreprise')->get();
        
        // Correction : Assurez-vous que le champ est 'libelle' ou 'nom_produit' selon votre table Produits
        $data['produits']    = Produit::where('etat', 1)->orderBy('libelle')->get();

        // 3. Récupération de la liste formatée via le service
        $data['importations'] = $this->service->getImportationsList(
            $directionId ? (int)$directionId : null,
            $exploitantId ? (int)$exploitantId : null,
            $mois ? (int)$mois : null
        );

        return view('importations.index', $data);
    }

    /**
     * Récupère les détails complets d'une importation pour le modal (AJAX).
     */
    public function show($id): JsonResponse
    {
        try {
            // Utilisation de la relation produitScillages définie dans le modèle Importation
            $importation = $this->service->find($id)->load([
                'produitScillages.produit', 
                'exploitant', 
                'direction'
            ]);
            
            return response()->json([
                'status' => 'success',
                'data'   => $importation
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Importation introuvable : ' . $e->getMessage()
            ], 404);
        }
    }

    /**
     * Enregistre une nouvelle Importation.
     */
    public function store(Request $request, ?string $formRequestClass = null): JsonResponse
    {
        try {
            // On passe toutes les données au service qui gère la transaction
            $importation = $this->service->saveImportation($request->all());

            return response()->json([
                'status'  => 'success',
                'message' => 'Le dossier d\'importation a été enregistré avec succès.',
                'data'    => $importation
            ]);
        } catch (\Exception $e) {
            Log::error("Erreur Store Importation : " . $e->getMessage());
            return response()->json([
                'status'  => 'error',
                'message' => 'Échec de l\'enregistrement : ' . $e->getMessage()
            ], 422);
        }
    }

    /**
     * Met à jour une Importation existante.
     */
    public function update(Request $request, $id, ?string $formRequestClass = null): JsonResponse
    {
        try {
            $data = $request->all();
            $data['id'] = $id; 

            $importation = $this->service->saveImportation($data);

            return response()->json([
                'status'  => 'success',
                'message' => 'Le dossier d\'importation a été mis à jour avec succès.',
                'data'    => $importation
            ]);
        } catch (\Exception $e) {
            Log::error("Erreur Update Importation ID $id : " . $e->getMessage());
            return response()->json([
                'status'  => 'error',
                'message' => 'Échec de la mise à jour : ' . $e->getMessage()
            ], 422);
        }
    }

    /**
     * Supprime l'importation via le service.
     */
    public function destroy($id): JsonResponse
    {
        try {
            $this->service->deleteImportation($id);
            
            return response()->json([
                'status'  => 'success',
                'message' => 'L\'importation a été supprimée avec succès.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Erreur lors de la suppression : ' . $e->getMessage()
            ], 422);
        }
    }
}