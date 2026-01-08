<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UtilisateurController;
use App\Http\Controllers\Cours;
use App\Http\Controllers\Categories;
use App\Http\Controllers\EnseignantController;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\InscriptionController;

Route::get('/', [InscriptionController::class, 'Accueil']);
Route::get('/cours', [InscriptionController::class, 'CoursAcces']);
Route::get('/categories', [InscriptionController::class, 'CategoriesAcces']);

// pour Tous

Route::get('/apropos', function () {
    return view('tous.apropose');
});

Route::get('/contact', function () {
    return view('tous.contacts');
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
Route::get('/Enseignant',function() {
    return view('enseigant.dashboard');
})->name('AccesEnseigiant');
Route::get('/Enseignant/Profile',[EnseignantController::class, 'profile'])->name('Enseignant.Profile');
Route::put('/Enseignant/Profile',[EnseignantController::class, 'profileUpdate'])->name('Enseignant.Profile.miseAjour');
Route::get('/Enseignant/MesCours',[EnseignantController::class, 'MesCours'])->name('Enseignant.MesCours');
Route::get('/Enseignant/List/Etudiants/{coursId}',[EnseignantController::class, 'ListEtud'])->name('Enseignant.ListEtud');
// Etudiant
Route::get('/Etudiant/Profile',[EtudiantController::class, 'profile'])->name('Etudiant.Profile');
Route::put('/Etudiant/Profile',[EtudiantController::class, 'profileUpdate'])->name('Etudiant.Profile.miseAjour');
Route::get('/Etudiant/MesCours',[EtudiantController::class, 'MesCours'])->name('Etudiant.MesCours');
Route::get('/Etudiant/TousCours',[EtudiantController::class, 'TousCours'])->name('Etudiant.TousCours');
//Inscription
Route::post('/Etudiant/Inscription',[InscriptionController::class, 'store'])->name('Inscription');


// cours
Route::post('/cours/store', [Cours::class, 'store']);
// categorie
Route::post('/categories/store', [Categories::class, 'store']);
