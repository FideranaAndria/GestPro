<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ProformaController;
use App\Http\Controllers\ProformaDetailController;
use App\Http\Controllers\BonDeCommandeController;
use App\Http\Controllers\LivraisonController;
use App\Http\Controllers\BonDeLivraisonController;
use App\Http\Controllers\FactureController;
use App\Http\Controllers\PaiementController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\CommandeController;
use App\Http\Controllers\ChartController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| Routes Publiques (sans authentification)
|--------------------------------------------------------------------------
*/

// Redirection racine vers login
Route::get('/', function () {
    return redirect()->route('login');
})->name('home');

// Page de login
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

/*
|--------------------------------------------------------------------------
| Routes Protégées (nécessitent authentification)
|--------------------------------------------------------------------------
*/

Route::middleware(['simple.auth'])->group(function () {
    
    // Déconnexion
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Dashboard principal
    Route::get('/accueil', [PageController::class, 'accueil'])->name('accueil');
    
    // Routes API pour les graphiques
    Route::prefix('api/charts')->name('charts.')->group(function () {
        Route::get('/chiffre-affaire', [ChartController::class, 'chiffreAffaire'])->name('chiffre-affaire');
        Route::get('/status-commandes', [ChartController::class, 'statusCommandes'])->name('status-commandes');
        Route::get('/status-proformas', [ChartController::class, 'statusProformas'])->name('status-proformas');
        Route::get('/status-paiements', [ChartController::class, 'statusPaiements'])->name('status-paiements');
        Route::get('/nouveaux-clients', [ChartController::class, 'nouveauxClients'])->name('nouveaux-clients');
        Route::get('/top-clients', [ChartController::class, 'topClients'])->name('top-clients');
        Route::get('/evolution-proformas', [ChartController::class, 'evolutionProformas'])->name('evolution-proformas');
        Route::get('/statistiques-globales', [ChartController::class, 'statistiquesGlobales'])->name('statistiques-globales');
    });
    
    // Routes CRUD principales
    Route::resource('clients', ClientController::class);
    
    Route::resource('proformas', ProformaController::class);
    Route::put('/proformas/{id}/status', [ProformaController::class, 'updateStatus'])->name('proformas.updateStatus');
    Route::get('/proformas/{proforma}/ajax-details', [ProformaController::class, 'ajaxDetails'])->name('proformas.ajax-details');
    
    Route::resource('paiements', PaiementController::class);
    
    Route::resource('livraisons', LivraisonController::class);
    Route::post('/livraisons/{livraison}/generer-bon-de-livraison', [LivraisonController::class, 'genererBonDeLivraison'])
        ->name('livraisons.generer_bon_de_livraison');
    
    // Routes pour les détails de proforma
    Route::get('/proforma_details/{proforma}', [ProformaDetailController::class, 'index'])->name('proforma_details.index'); 
    Route::get('/proforma_details/create/{proforma}', [ProformaDetailController::class, 'create'])->name('proforma_details.create');
    Route::post('/proforma_details/{proforma}', [ProformaDetailController::class, 'store'])->name('proforma_details.store');
    Route::get('/proforma_details/{proforma_detail}/edit', [ProformaDetailController::class, 'edit'])->name('proforma_details.edit');
    Route::put('/proforma_details/{proforma_detail}', [ProformaDetailController::class, 'update'])->name('proforma_details.update');
    Route::delete('/proforma_details/{proforma_detail}', [ProformaDetailController::class, 'destroy'])->name('proforma_details.destroy');
    
    // Routes pour les bons de commande
    Route::resource('bon_de_commandes', BonDeCommandeController::class);
    Route::get('bon_de_commandes/create-from-proforma/{proforma}', [BonDeCommandeController::class, 'createFromProforma'])
        ->name('bon_de_commandes.create-from-proforma');
    Route::put('bon_de_commandes/{bon_de_commande}/statut', [BonDeCommandeController::class, 'updateStatut'])
        ->name('bon_de_commandes.update-statut');
    Route::get('proformas/{proforma}/generate-bon-commande', [BonDeCommandeController::class, 'createFromProforma'])
        ->name('proformas.generate-bon-commande');
    
    // Routes pour les bons de livraison
    Route::resource('bon_de_livraisons', BonDeLivraisonController::class);
    Route::get('bon-de-livraisons/create', [BonDeLivraisonController::class, 'create'])
        ->name('bon-de-livraisons.create');
    Route::get('bon-de-livraisons/create-from-proforma/{proforma}', [BonDeLivraisonController::class, 'createFromProforma'])
        ->name('bon-de-livraisons.create-from-proforma');
    Route::get('bon-de-livraisons/proforma-details/{proforma}', [BonDeLivraisonController::class, 'getProformaDetails'])
        ->name('bon-de-livraisons.proforma-details');
    Route::get('bon-de-livraisons/{bonDeLivraison}/pdf', [BonDeLivraisonController::class, 'generatePdf'])
        ->name('bon-de-livraisons.pdf');
    Route::post('bon-de-livraisons/{bonDeLivraison}/link-proforma', [BonDeLivraisonController::class, 'linkProforma'])
        ->name('bon-de-livraisons.link-proforma');
    
    // Routes optionnelles
    Route::resource('factures', FactureController::class);
    
    // Routes pour les pages statiques
    Route::get('/commandes', [PageController::class, 'commandes'])->name('commandes.index');
    Route::get('/paiement', [PageController::class, 'paiement'])->name('paiement.index');
    
    // Route pour le contrôleur Commande
    Route::get('/commandes', [CommandeController::class, 'index'])->name('commandes.index');
});