<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\PropertyController;
use App\Http\Middleware\CheckRole;

/* ROUTE POUR LE FRONTEND */

/* Route::get('/', function () {
    return view('welcome');
})->name('home'); */

Route::get('/', [\App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/rent', [\App\Http\Controllers\louerController::class, 'index'])->name('rent');

Route::get('/sell', [\App\Http\Controllers\vendreController::class, 'index'])->name('sell');

Route::get('/furnished', [App\Http\Controllers\meubleController::class, 'index'])->name('furnished');

Route::get('/sell/rent', function () {
    return view('vendre_louer');
})->name('sell.rent');

Route::get('/agency', function () {
    return view('agence');
})->name('agency');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::get('/request', function () {
    return view('demande');
})->name('request');

Route::get('/house', [\App\Http\Controllers\maisonController::class, 'index'])->name('house');

Route::get('/apartment', [\App\Http\Controllers\appartementController::class, 'index'])->name('apartment');

Route::get('/villa', [\App\Http\Controllers\villaController::class, 'index'])->name('villa');

Route::get('/homes', [\App\Http\Controllers\homesController::class, 'index'])->name('homes');

Route::get('/appartment', [\App\Http\Controllers\appartmentController::class, 'index'])->name('appartment');

Route::get('/land', [\App\Http\Controllers\terrainController::class, 'index'])->name('land');

Route::get('/villa/furnished', [\App\Http\Controllers\villa_meubleController::class, 'index'])->name('villa.furnished');

Route::get('/apartment/furnished', [\App\Http\Controllers\appartement_meubleController::class, 'index'])->name('apartment.furnished');

Route::get('/sell/submit', function () {
    return view('mettre_en_vente');
})->name('sell.submit');

Route::get('/rent/submit', function () {
    return view('mettre_en_location');
})->name('rent.submit');

Route::get('/property/management', function () {
    return view('gestion_bien');
})->name('property.management');

Route::get('/market', function () {
    return view('marche');
})->name('market');

Route::get('/advice', function () {
    return view('conseil');
})->name('advice');



/* ROUTE POUR LES FAVORIS */ 

Route::get('/favoris', [\App\Http\Controllers\FavorisController::class, 'favoris'])->name('favoris');

Route::get('/request/confirmation', function() {
    return view('admin.demande_confirmation');
})->name('request.confirmation');

Route::get('/option/confirmation', function () {
    return view('admin.option_confirmation');
})->name('option.confirmation');

Route::get('/message/confirmation', function () {
    return view('admin.message_confirmation');
})->name('message.confirmation');


/* Route backend pour l'admin */

/* Route post pour les formulaires qui sont sur public */

Route::post('/option/store', [\App\Http\Controllers\Backoffice\OptionController::class, 'store'])->name('option.store');
Route::post('/property/store', [\App\Http\Controllers\Backoffice\PropertyController::class, 'store'])->name('property.store');
Route::post('/message/store', [\App\Http\Controllers\Backoffice\MessageController::class, 'store'])->name('message.store');

Route::prefix('backoffice')->name('backoffice.')->middleware(['auth', CheckRole::class . ':admin,secretaire'])->group(function () {

   /* Route::get('/', function () {
        return view('backoffice.dashboard');
    })->name('dashboard'); */

    Route::get('/', [\App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('message', App\Http\Controllers\Backoffice\MessageController::class)->except(['show']);
    Route::resource('property', \App\Http\Controllers\Backoffice\PropertyController::class)->except(['show']);
    Route::resource('option', \App\Http\Controllers\Backoffice\OptionController::class)->except(['show']);

    /* Route statut pour les demandes */
    Route::patch('/property/{id}/statut', [\App\Http\Controllers\Backoffice\PropertyController::class, 'updateStatut'])->name('property.updateStatut');

    Route::middleware(CheckRole::class . ':admin')->group(function () {
        Route::resource('bien', App\Http\Controllers\Backoffice\BienController::class)->except(['show']);
        Route::resource('category', App\Http\Controllers\Backoffice\CategoryController::class)->except(['show']);
    });  
    
    Route::get('/profil', [\App\Http\Controllers\Backoffice\ProfController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [\App\Http\Controllers\Backoffice\ProfController::class, 'update'])->name('profil.update');
});

/* Route pour la connexion backend */

Route::get('/login', [\App\Http\Controllers\AuthController::class, 'showLoginForm'])->name('login.form');
Route::post('/login', [\App\Http\Controllers\AuthController::class, 'login'])->name('login');
Route::delete('/logout', [\App\Http\Controllers\AuthController::class, 'logout'])->name('logout');

/* Route pour show permettant de montrer le détail sur un bien */
Route::get('/biens/{bien}', [\App\Http\Controllers\ShowController::class, 'show'])->name('biens.show');

/* Route pour le formulaire de recherche de bien */
Route::get('/recherche', [\App\Http\Controllers\TypeController::class, 'rechercher'])->name('recherche.rechercher');

/* Route pour mention légale y compris terme et condition d'utilisation */

Route::get('/legal/notice', function() {
    return view('legal');
})->name('legal.notice');

Route::get('/terms/conditions', function() {
    return view('terms');
})->name('terms.conditions');


use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;
use App\Models\Bien;

Route::get('/generate-sitemap', function () {

    $sitemap = Sitemap::create();

    // Page statique

    $sitemap
        ->add(Url::create('/'))
        ->add(Url::create('/rent'))
        ->add(Url::create('/sell'))
        ->add(Url::create('/furnished'))
        ->add(Url::create('/sell/rent'))
        ->add(Url::create('/agency'))
        ->add(Url::create('/contact'))
        ->add(Url::create('/request'))
        ->add(Url::create('/house'))
        ->add(Url::create('/apartment'))
        ->add(Url::create('/villa'))
        ->add(Url::create('/homes'))
        ->add(Url::create('/land'))
        ->add(Url::create('/appartment'))
        ->add(Url::create('/villa/furnished'))
        ->add(Url::create('/apartment/furnished'))
        ->add(Url::create('/sell/submit'))
        ->add(Url::create('/rent/submit'))
        ->add(Url::create('/property/management'))
        ->add(Url::create('/market'))
        ->add(Url::create('/advice'));

    //Biens dynamique
    foreach (Bien::all() as $bien) {
        $sitemap->add(Url::create("/biens/{$bien->id}"));
    }
    
    $sitemap->writeToFile(public_path('sitemap.xml'));

    return 'Sitemap généré avec succès !';
});
