<?php

namespace App\Http\Controllers;

use App\Models\Cours;
use App\Models\Inscription;
use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class EnseignantController extends Controller {
    function profile(){
        $Informations = Utilisateur::find(Session::get('Id_Currente_User'));
        return view('enseigant.profile', ["information" => $Informations]);
    }
    function profileUpdate(Request $request){
        $Informations = Utilisateur::find(Session::get('Id_Currente_User'));
        Utilisateur::find(Session::get('Id_Currente_User'))->update($request->all());
        return redirect()->route('Enseignant.Profile')->with('Alert',"Les modifications ont été enregistrées avec succès")->with('information', $Informations);
    }
    function MesCours(){
        $Informations = Utilisateur::find(Session::get('Id_Currente_User'));
        $cours = Cours::where('enseignantId', '=', Session::get('Id_Currente_User'))->paginate(9);
        
        return view('enseigant.cours', ['information'=>$Informations, 'cours'=>$cours]);
    }
    function ListEtud($coursId){
        $information = Utilisateur::find(Session::get('Id_Currente_User'));
        
        $cours = Cours::with('enseignant')
            ->where('id', $coursId)
            ->where('enseignantId', Session::get('Id_Currente_User'))
            ->firstOrFail();
        
        // Méthode 1: Récupérer directement les étudiants avec jointure SQL
        $etudiants = DB::table('inscriptions')
            ->select(
                'utilisateurs.id',
                'utilisateurs.nom',
                'utilisateurs.prenom',
                'utilisateurs.email',
                'utilisateurs.sexe',
                'utilisateurs.is_active',
                'utilisateurs.dateNaissance',
                'utilisateurs.created_at',
                'inscriptions.dateInscription'
            )
            ->join('utilisateurs', 'inscriptions.etudiantId', '=', 'utilisateurs.id')
            ->where('inscriptions.coursId', $coursId)
            ->where('utilisateurs.role', 'etudiant')
            ->get();
        
        $stats = [
            'hommes' => $etudiants->where('sexe', 'Male')->count(),
            'femmes' => $etudiants->where('sexe', 'Femelle')->count(),
        ];
        
        return view('enseigant.etudiants', compact('cours', 'information', 'etudiants', 'stats'));
    }
    }



