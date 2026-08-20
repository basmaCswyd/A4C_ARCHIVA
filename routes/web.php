<?php

use App\Http\Controllers\FournisseurController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\StatistiqueController;



// Routes pour le suivi (Logs) et la Clôture
Route::post('/services/{id}/logs', [ServiceController::class, 'storeLog'])->name('services.logs.store');
Route::post('/services/{id}/close', [ServiceController::class, 'closeService'])->name('services.close');

Route::get('/statistiques', [StatistiqueController::class, 'index'])->name('statistiques');
// Page de liste
Route::get('/categories', [CategorieController::class, 'index'])->name('categories.index');

Route::get('/services/{id}/export', [ServiceController::class, 'export'])->name('services.export');
// Action d'enregistrement
Route::post('/categories', [CategorieController::class, 'store'])->name('categories.store');

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');


// Cette ligne seule suffit à créer "categories.edit"
Route::resource('categories', CategorieController::class);
Route::get('/categories/create', [CategorieController::class, 'create'])->name('categories.create');
Route::post('/categories/store', [CategorieController::class, 'store'])->name('categories.store');

// CRUD Fournisseurs
Route::resource('fournisseurs', FournisseurController::class);
Route::get('/fournisseurs/{id}/export', [FournisseurController::class, 'export'])->name('fournisseurs.export');
// CRUD Services
Route::resource('services', ServiceController::class);
Route::get('/archivage', [ServiceController::class, 'archive'])->name('archive');
Route::post('/categories/ajax', function (Illuminate\Http\Request $request) {
    $cat = \App\Models\Categorie::create($request->all());
    return response()->json($cat);
})->name('categories.store.ajax');

//les exports imports 

Route::get('/export-fournisseurs', [DashboardController::class, 'exportFournisseurs'])->name('export.fournisseurs');
Route::get('/export-services', [DashboardController::class, 'exportServices'])->name('export.services');
Route::post('/import-fournisseurs', [DashboardController::class, 'importFournisseurs'])->name('import.fournisseurs');