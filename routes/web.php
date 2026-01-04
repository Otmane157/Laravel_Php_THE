<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UtilisateurController;
Route::get('/', function () {
    return view('accueil');
});

Route::get('/test', function () {
    return view('test2');
});


// utilisateurs
Route::get('/inscrire', [UtilisateurController::class, 'create']);
Route::post('/inscrire', [UtilisateurController::class, 'store'])->name('utilisateurs.store');
Route::get('/inscrire/signIn', [UtilisateurController::class, 'Seconnecter'])->name('utilisateurs.signIn');
Route::post('/inscrire/signIn', [UtilisateurController::class, 'Authentification'])->name('utilisateurs.Authentification');
// Acces
Route::get('/Acces',function() {
    return view('admin_acces');
})->name('AccesAdmin');
