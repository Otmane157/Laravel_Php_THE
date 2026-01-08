<?php

namespace App\Http\Controllers;

use App\Models\Categories;
use App\Models\Cours;
use App\Models\Inscription;
use Illuminate\Http\Request;

class InscriptionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }
    public function Accueil()
    {
        $cours = Cours::limit(10)->get();
        return view('accueil', ['cours' => $cours]);
    }
    public function CoursAcces()
    {
        $cours = Cours::all();
        return view('tous.cours', ['cours' => $cours]);
    }
    public function CategoriesAcces()
    {
        $categories = Categories::all();
        return view('tous.categorie', ['categories' => $categories]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Inscription::create($request->all());
        return redirect()->route('Etudiant.MesCours')->with('Inscription', "Votre inscription a été enregistrée avec succès");
    }

    /**
     * Display the specified resource.
     */
    public function show(Inscription $inscription)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Inscription $inscription)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Inscription $inscription)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Inscription $inscription)
    {
        //
    }
}
