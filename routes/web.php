<?php
use App\Http\Controllers\EchantillonController;
use Illuminate\Support\Facades\Route;

// Route d'accueil (Page de bienvenue)
Route::get('/', function () {
    return view('welcome');
});

// Affichage du formulaire
Route::get('/formulaire', [EchantillonController::class, 'create'])->name('echantillons.create');

// Enregistrement séparé pour chaque partie
Route::post('/formulaire/partie1', [EchantillonController::class, 'storePartie1'])->name('echantillons.store1');
Route::post('/formulaire/partie2', [EchantillonController::class, 'storePartie2'])->name('echantillons.store2');

// Affichage de la page de recueil (la liste)
Route::get('/liste', [EchantillonController::class, 'index'])->name('echantillons.liste');

// --- ROUTES POUR LE TÉLÉCHARGEMENT EXCEL ---
Route::get('/liste/export/partie1', [EchantillonController::class, 'exportPartie1'])->name('echantillons.export1');
Route::get('/liste/export/partie2', [EchantillonController::class, 'exportPartie2'])->name('echantillons.export2');