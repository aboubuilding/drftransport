<?php

namespace App\Http\Controllers;

use App\Services\CoupeService;
use App\Models\Essence;
use App\Models\Exploitant;
use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class CoupeController extends BaseController
{
    /**
     * Injection du service CoupeService.
     */
    public function __construct(CoupeService $service)
    {
        parent::__construct($service);
    // Doit correspondre au nom dans le modèle Coupe
    $this->relation = 'detailCoupes';
    }

    /**
     * Affiche la liste des coupes avec reporting enrichi et filtres.
     */
    public function index(Request $request): View
    {
        // 1. Préparer les filtres pour le service
        $filters = [
            'direction_id'    => $request->get('direction_id'),
            'month'           => $request->get('month'),
            'entreprise_name' => $request->get('entreprise')
        ];

        // 2. Récupérer les données pour les listes déroulantes (Select2)
        $data['directions']  = $this->service->getDirectionsList();
        $data['exploitants'] = Exploitant::where('etat', 1)->orderBy('nom_entreprise')->get();
        $data['essences']    = Essence::where('etat', 1)->orderBy('libelle')->get();
        
        // Correction ici : Assurez-vous que le champ est libelle ou nom_produit selon votre DB
        $data['produits']    = Produit::where('etat', 1)->orderBy('libelle')->get();

        // 3. Définir les types de coupes
        $data['types_coupe'] = [
            1 => 'Dégagement',
            2 => 'Défrichage',
            3 => 'Coupe rase'
        ];

        // 4. Récupérer les données du reporting
        $data['reportings'] = $this->service->getCoupesReporting($filters);

        return view('coupes.index', $data);
    }

    /**
     * Récupère les détails complets d'une coupe pour le modal (AJAX).
     */
    public function show($id): JsonResponse
{
    try {
        // On récupère la coupe directement depuis le modèle pour éliminer tout doute
        // On utilise les noms exacts de vos relations définies dans Coupe.php
        $coupe = \App\Models\Coupe::with([
            'detailCoupes.essence', 
            'exploitant', 
            'direction', 
            'produitScillages.produit'
        ])->find($id);

        if (!$coupe) {
            return response()->json([
                'status' => 'error',
                'message' => 'Dossier introuvable (ID: '.$id.')'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data'   => $coupe
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Erreur serveur : ' . $e->getMessage()
        ], 500);
    }
}
    /**
     * Enregistrement d'une nouvelle Coupe.
     */
    public function store(Request $request, ?string $formRequestClass = null): JsonResponse
    {
        // Utilisation du chemin absolu pour éviter l'erreur "Class not found"
        if (!class_exists('\App\Http\Requests\CoupeRequest')) {
            return response()->json(['status' => 'error', 'message' => 'Fichier CoupeRequest introuvable dans app/Http/Requests/'], 500);
        }

        $coupeRequest = new \App\Http\Requests\CoupeRequest();
        $validatedData = $request->validate($coupeRequest->rules(), $coupeRequest->messages());

        try {
            $coupe = $this->service->saveCoupe($validatedData);

            return response()->json([
                'status'  => 'success',
                'message' => 'Dossier de coupe créé avec succès (Réf: ' . $coupe->num_reference . ').',
                'data'    => $coupe
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Erreur lors de l\'enregistrement : ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mise à jour d'une Coupe existante.
     */
    public function update(Request $request, $id, ?string $formRequestClass = null): JsonResponse
    {
        // Utilisation du chemin absolu
        $coupeRequest = new \App\Http\Requests\CoupeRequest();
        $validatedData = $request->validate($coupeRequest->rules(), $coupeRequest->messages());

        try {
            $validatedData['id'] = $id; 
            $coupe = $this->service->saveCoupe($validatedData);

            return response()->json([
                'status'  => 'success',
                'message' => 'Dossier de coupe mis à jour avec succès.',
                'data'    => $coupe
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Erreur lors de la modification : ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Suppression d'une coupe.
     */
    public function destroy($id): JsonResponse
{
    try {
        return \DB::transaction(function () use ($id) {
            $coupe = \App\Models\Coupe::findOrFail($id);

            // 1. Vérifier si la coupe est liée à des autorisations (Sécurité métier)
            if ($coupe->autorisations()->count() > 0) {
                throw new \Exception("Impossible de supprimer : ce dossier possède déjà des autorisations de transport.");
            }

            // 2. Supprimer les données liées dans les tables pivots/enfants
            // On utilise les noms de relations définis dans votre modèle Coupe.php
            $coupe->detailCoupes()->delete();
            $coupe->produitScillages()->delete();

            // 3. Supprimer la coupe elle-même
            $coupe->delete();

            return response()->json([
                'status'  => 'success',
                'message' => 'Le dossier de coupe a été supprimé avec succès.'
            ]);
        });
    } catch (\Exception $e) {
        return response()->json([
            'status'  => 'error',
            'message' => $e->getMessage()
        ], 422);
    }
}
}