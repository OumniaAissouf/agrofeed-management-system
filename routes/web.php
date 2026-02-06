<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DatabaseController;
use App\Http\Controllers\SouchController;
use App\Http\Controllers\TypeController;
use App\Http\Controllers\ConsommationController;
use App\Http\Controllers\TransporteurController;
use App\Http\Controllers\VehiculesController;
use App\Http\Controllers\FraisDeTransportController;
use App\Http\Controllers\MouvementController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\SousClientController;
use App\Http\Controllers\EleveurController;
use App\Http\Controllers\BandeController;
use App\Http\Controllers\RowController;
use App\Http\Controllers\MouvementController2;
use App\Http\Controllers\BCController;

// Page d'accueil

Route::get('/Accueil', function () {
    return view('info.Accueil');
});
Route::get( '/produits', function () {
    return view('info.produits');
});
Route::get('/services', function () {
    return view('info.services');
});
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');


// Route pour afficher les blocages
Route::get('/blocages', [BCController::class, 'index'])->name('bc.index');

// Route pour télécharger les données en PDF
Route::get('bc/download/{id}', [BCController::class, 'downloadPdf'])->name('bc.downloadPdf');

// Connexion à la base de données
Route::get('/', function () {
    return view('db_access');
});
Route::post('/store', [DatabaseController::class, 'store'])->name('database.store');

//souches
Route::resource( 'souches', SouchController::class);


// Types
Route::resource('types', TypeController::class);

// Consommations
Route::resource('consommations', ConsommationController::class);

// Transporteurs
Route::resource('transporteurs', TransporteurController::class);

// Véhicules
Route::resource( 'vehicules', VehiculesController::class);

// Frais de transport
Route::resource('frais_de_transportes', FraisDeTransportController::class);

// Mouvements
Route::resource('mouvements', MouvementController::class);

// Clients
Route::resource('clients', ClientController::class);

// Sous-clients
Route::resource('sous_clients', SousClientController::class);

// Éleveurs
Route::resource('eleveurs', EleveurController::class);

// Bandes
Route::resource('bandes', BandeController::class);
Route::get('/get-consommations', [BandeController::class, 'getConsommations'])->name('get.consommations');
Route::get('/bandes/{id}', [BandeController::class, 'show'])->name('bandes.show');

// Rows (lignes)
Route::resource('rows', RowController::class);
Route::get('/bandes/{bande}/rows', [RowController::class, 'index'])->name('bandes.rows.index');
Route::put(uri: 'rows/{row}', action: [RowController::class, 'update'])->name('rows.update');
Route::get('rows/{row}/edit', [RowController::class, 'edit'])->name('rows.edit');

// Gestion (MouvementController2)
Route::resource(name: 'GESTION', controller: MouvementController2::class);

