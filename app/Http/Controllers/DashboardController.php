<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\View\View;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    /**
     * @var DashboardService
     */
    protected $dashboardService;

    /**
     * Injection du service de statistiques forestières.
     */
    public function __construct(DashboardService $dashboardService)
    {
        // On s'assure que seul un utilisateur authentifié accède au dashboard
        $this->middleware('auth');
        $this->dashboardService = $dashboardService;
    }

    /**
     * Affiche la vue principale du tableau de bord SGTF.
     */
    public function index(): View
    {
        try {
            // Récupération des données consolidées (Coupes, Importations, Transports)
            $stats = $this->dashboardService->getGlobalStats();

            // Retourne la vue située dans le dossier pages
            return view('dashboard', compact('stats'));
            
        } catch (\Exception $e) {
            // Log de l'erreur pour le débogage technique
            Log::error("Erreur Dashboard SGTF : " . $e->getMessage());

            // Retour avec un message d'erreur si le service échoue
            return view('dashboard', ['stats' => $this->getEmptyStats()])
                   ->with('error', 'Impossible de charger les statistiques en temps réel.');
        }
    }

    /**
     * Fournit une structure vide en cas d'erreur technique (Fail-safe).
     */
    private function getEmptyStats(): array
    {
        return [
            'total_exploitants' => 0,
            'total_coupes' => 0,
            'total_importations' => 0,
            'total_autorisations' => 0,
            'total_transports' => 0,
            'total_directions' => 0,
            'stats_autorisations' => ['actives' => 0],
            'recent_coupes' => collect([]),
            'recent_transports' => collect([]),
        ];
    }
}