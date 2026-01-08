<?php

namespace App\Http\Controllers;

use App\Models\Categories;
use App\Models\Cours as coursModel;
use App\Models\Utilisateur;
use Illuminate\Http\Request;

class Cours extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Categories::select('code', 'nom')->get();
        $Enseignants = Utilisateur::select('id', 'nom', 'prenom')->where('role', '=', 'prof')->get();
        // dd($Enseignants);
        return view('admin.dashboard', ['categories'=>$categories, 'Enseignants'=>$Enseignants]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // var_dump($request->all());
        coursModel::create($request->all());
        return redirect()->route('admin.dashboard')->with('SuccesC', 'Le cours a été ajouté avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
