<?php

use Illuminate\Support\Facades\Route;

// Importation des contrôleurs
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\UtilisateurController;
use App\Http\Controllers\DirectionController;
use App\Http\Controllers\ExploitantController;
use App\Http\Controllers\TypeProduitController;
use App\Http\Controllers\CoupeController; 
use App\Http\Controllers\ImportationController; 
use App\Http\Controllers\EssenceController; 
use App\Http\Controllers\AutorisationController;
use App\Http\Controllers\ProduitScillageController; // Nouveau : Transformation
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportingController;
use App\Http\Controllers\ProduitController;

/*
|--------------------------------------------------------------------------
| Web Routes - Système de Gestion de la Traçabilité Forestière (SGTF)
|--------------------------------------------------------------------------
*/

// Redirection vers le login par défaut
Route::get('/', function () {
    return redirect()->route('login');
});

// --- Authentification ---
Route::middleware(['guest'])->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// --- Zone Sécurisée ---
Route::middleware(['auth'])->group(function () {

    // Accueil / Tableau de bord (utilise ton DashboardService)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // 1. Administration & Référentiels
    Route::resource('produits', ProduitController::class);
    Route::resource('directions', DirectionController::class);
    Route::resource('utilisateurs', UtilisateurController::class);
    Route::resource('essences', EssenceController::class); // Teck, Iroko, etc.
    Route::resource('type-produits', TypeProduitController::class); // Bois d'œuvre, etc.

    // 2. Gestion des Partenaires
    Route::resource('exploitants', ExploitantController::class);
    // Route personnalisée pour le changement de statut
Route::patch('exploitants/{id}/status', [ExploitantController::class, 'updateStatus'])->name('exploitants.updateStatus');

    // 3. Flux d'Approvisionnement (Source du bois)
    Route::resource('coupes', CoupeController::class); 
    Route::get('/coupes/{id}', [CoupeController::class, 'show'])->name('coupes.show');
    Route::resource('importations', ImportationController::class);

    // 4. Flux de Transformation (Sciage)
    // Permet de tracer le passage de la bille au produit fini
    Route::resource('produit-scillages', ProduitScillageController::class);

    // 5. Flux Réglementaire : Autorisations & Détails
    // Routes spécifiques pour générer depuis une source
    Route::get('autorisations/creer/coupe/{coupe}', [AutorisationController::class, 'createFromCoupe'])->name('autorisations.from_coupe');
    Route::get('autorisations/creer/import/{import}', [AutorisationController::class, 'createFromImport'])->name('autorisations.from_import');
    
    Route::resource('autorisations', AutorisationController::class);
    
    // Gestion des lignes de détails (quantité à transporter par produit)
    Route::get('autorisations/{autorisation}/details', [AutorisationController::class, 'manageDetails'])->name('autorisations.details');

    // 6. Statistiques & Reporting (SGTF Analytics)
    Route::prefix('stats')->name('reportings.')->group(function () {
        Route::get('/flux-approvisionnement', [ReportingController::class, 'approvisionnement'])->name('approvisionnement');
        Route::get('/performance-exploitants', [ReportingController::class, 'exploitants'])->name('exploitants');
        Route::get('/bilan-essences', [ReportingController::class, 'essences'])->name('essences');
        Route::get('/export-donnees', [ReportingController::class, 'export'])->name('export');
    });

});