<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Services\BaseService;
use Illuminate\Support\Str;

class BaseController extends Controller
{
    protected $service;
    
    /**
     * Relation par défaut pour le comptage (ex: nombre d'autorisations par exploitant)
     */
    protected $relation = 'exploitants'; 
    
    /**
     * Chemin de la vue (ex: 'pages.autorisations.index')
     */
    protected $viewPath;                

    public function __construct(BaseService $service)
    {
        $this->service = $service;
    }

    /**
     * Affiche la liste ou retourne du JSON (pour DataTables ou AJAX)
     */
    public function index(Request $request)
    {
        // 1. Détection du nom de l'entité (ex: ProduitController -> Produit)
        $className = str_replace('Controller', '', class_basename($this));
        
        // 2. Détermination du pluriel en snake_case (ex: TypeProduit -> type_produits)
        $plural = Str::snake(Str::plural($className));

        // 3. Détermination du chemin de vue automatique
        $view = $this->viewPath ?? "$plural.index";

        // 4. Récupération des données via le service
        // On vérifie si une relation est définie pour charger les compteurs actifs
        $data = $this->relation 
            ? $this->service->getAllWithActiveCount($this->relation)
            : $this->service->all();

        // Gestion du retour AJAX (pour les listes dynamiques)
        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'data'   => $data
            ]);
        }

        // Retourne la vue avec les données injectées dynamiquement
        return view($view, [
            $plural  => $data,
            'entity' => $className
        ]);
    }

    /**
     * Enregistrement générique (Exploitants, Produits, etc.)
     */
    public function store(Request $request, ?string $formRequestClass = null): JsonResponse
    {
        // Validation via FormRequest spécifique ou simple Request
        $data = $formRequestClass ? app($formRequestClass)->validated() : $request->all();
        
        $result = $this->service->create($data);

        return response()->json([
            'status'  => 'success',
                'message' => 'L\'élément a été enregistré avec succès.',
            'data'    => $result
        ], 201);
    }

    /**
     * Mise à jour générique
     */
    public function update(Request $request, $id, ?string $formRequestClass = null): JsonResponse
    {
        $data = $formRequestClass ? app($formRequestClass)->validated() : $request->all();
        
        $result = $this->service->update($id, $data);

        return response()->json([
            'status'  => 'success',
            'message' => 'Mise à jour effectuée avec succès.',
            'data'    => $result
        ]);
    }

    /**
     * Suppression (ou désactivation selon la logique du service)
     */
    public function destroy($id): JsonResponse
    {
        $deleted = $this->service->delete($id);
        
        if (!$deleted) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Impossible de traiter cette opération. L\'élément est peut-être lié à d\'autres enregistrements.'
            ], 400);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Suppression effectuée avec succès.'
        ]);
    }

    /**
     * Récupération d'un élément seul (pour les Modals de modification)
     */
    public function show($id): JsonResponse
    {
        $result = $this->service->find($id); 
        
        return response()->json([
            'status' => 'success',
            'data'   => $result
        ]);
    }
}