<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UtilisateurController;
use App\Http\Controllers\Cours;
use App\Http\Controllers\Categories;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\InscriptionController;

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
// Admin
Route::get('/admin',[Cours::class, 'create'])->name('admin.dashboard');
Route::get('/admin/Etudiant',[UtilisateurController::class, "Etudiant"])->name('admin.Etudiant');
Route::get('/admin/Enseignant',[UtilisateurController::class, "Enseignant"])->name('admin.Enseignant');
Route::get('/admin/Cours',[UtilisateurController::class, "Cours"])->name('admin.Cours');
Route::get('/admin/Categories',[UtilisateurController::class, "Categories"])->name('admin.Categories');
// Enseigiant
Route::get('/Enseigiant',function() {
    return view('enseigant.dashboard');
})->name('AccesEnseigiant');
// Etudiant
Route::get('/Etudiant/Profile',[EtudiantController::class, 'profile'])->name('Etudiant.Profile');
Route::put('/Etudiant/Profile',[EtudiantController::class, 'profileUpdate'])->name('Etudiant.Profile.miseAjour');
Route::get('/Etudiant/MesCours',[EtudiantController::class, 'MesCours'])->name('Etudiant.MesCours');
Route::get('/Etudiant/TousCours',[EtudiantController::class, 'TousCours'])->name('Etudiant.TousCours');
//Inscription
Route::post('/Etudiant/Inscription',[InscriptionController::class, 'store'])->name('Inscription');







// pour Tous
Route::get('/cours', function () {
    return view('tous.cours');
});

Route::get('/categories', function () {
    return view('tous.categorie');
});

Route::get('/apropos', function () {
    return view('tous.apropose');
});

Route::get('/contact', function () {
    return view('tous.contacts');
});

// cours
Route::post('/cours/store', [Cours::class, 'store']);
// categorie
Route::post('/categories/store', [Categories::class, 'store']);
