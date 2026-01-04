<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Utilisateur;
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
            switch ($request->input('role')) {
                case 'admin':
                    return redirect()->route('AccesAdmin');
                case 'prof':
                    echo "prof";  
                    break;                
                case 'etudiant':
                    echo "etudiant";  
                    break;                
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
