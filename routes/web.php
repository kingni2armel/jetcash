<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// Chaque page a une adresse par langue : le nom de la route est « fr.… » ou « en.… ».
$pages = [
    'fr' => ['home' => '/', 'currencies' => 'devises', 'transfer' => 'transfert-argent', 'contact' => 'contact', 'rate' => 'taux-du-jour', 'legal' => 'informations-legales'],
    'en' => ['home' => 'en', 'currencies' => 'en/currencies', 'transfer' => 'en/money-transfer', 'contact' => 'en/contact', 'rate' => 'en/rate', 'legal' => 'en/legal'],
];

foreach ($pages as $locale => $paths) {
    Route::middleware("locale:$locale")->name("$locale.")->group(function () use ($paths) {
        foreach (['home', 'currencies', 'transfer', 'legal'] as $page) {
            Route::get($paths[$page], [PageController::class, $page])->name($page);
        }
        Route::get($paths['contact'], [ContactController::class, 'show'])->name('contact');
        Route::post($paths['contact'], [ContactController::class, 'send'])->name('contact.send');
        Route::get($paths['rate'], [ContactController::class, 'rate'])->name('rate');
    });
}

// Adresses de l'ancien site.
Route::permanentRedirect('accueil', '/');
Route::permanentRedirect('fr', '/');
Route::permanentRedirect('apropos', '/contact#bureaux');
Route::permanentRedirect('listedevises', '/devises');
Route::permanentRedirect('listedespays', '/transfert-argent#pays');
Route::permanentRedirect('listepartenaire', '/#partenaires');
