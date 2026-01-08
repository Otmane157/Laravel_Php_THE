<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Utilisateur;
use App\Models\Cours;
use App\Models\Categories;
use Illuminate\Support\Facades\Session;

class UtilisateurController extends Controller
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
        return view('inscrire');
    }
    public function Seconnecter()
    {
        return view('seConnecter');
    }
    public function Authentification(Request $request)
    {
        $Check = DB::table('utilisateurs')
                ->where('email', "=", $request->input('email'))
                ->where('pwd',"=",$request->input('password'))
                ->where('role',"=", $request->input('role'))
                ->exists();
        if($Check) {
            $info = DB::table('utilisateurs')->where('email', "=", $request->input('email'))->get();
            // Utilisateur::find($info[0]->id)->update(['is_active' => true]);
            Session::put('Id_Currente_User', $info[0]->id);

            switch ($request->input('role')) {
                case 'admin':
                    return redirect()->route('admin.dashboard');
                case 'prof':
                    return redirect()->route('Enseignant.Profile');
                case 'etudiant':
                    return redirect()->route('Etudiant.Profile');
                default:    
                     return redirect()->to(url()->current())->with('erreur', 'Role Not existe!');
            }
        }else {
            return redirect()->to(url()->current())->with('erreur', 'information fausse!');
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Utilisateur::create($request->all());
        return redirect()->route('utilisateurs.signIn')->with('success', "Utilisateur cree avec success!");
        // var_dump($request->all());
    }

    public function Etudiant(){
        $Etudiants = Utilisateur::all()->where('role', '=', 'etudiant');
        return view('admin.etudiant', ['Lists' => $Etudiants]);
    }
    public function Enseignant(){
        $Enseignant = Utilisateur::all()->where('role', '=', 'prof');
        return view('admin.enseignant', ['Lists' => $Enseignant]);
    }
    public function Cours(){
        $Cours = Cours::all();
        return view('admin.cours', ['Lists' => $Cours]);
    }
    public function Categories(){
        $Categories = Categories::all();
        return view('admin.categorie', ['Lists' => $Categories]);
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
