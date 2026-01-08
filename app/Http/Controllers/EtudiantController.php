<?php

namespace App\Http\Controllers;

use App\Models\Cours;
use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class EtudiantController extends Controller
{
    function Profile() {
        $Informations = Utilisateur::find(Session::get('Id_Currente_User'));
        return view('etudiant.profile', ['information'=>$Informations]);
    }
    function profileUpdate(Request $request) {
        $Informations = Utilisateur::find(Session::get('Id_Currente_User'));
        Utilisateur::find(Session::get('Id_Currente_User'))->update($request->all());
        return redirect()->route('Etudiant.Profile')->with('Alert',"Les modifications ont été enregistrées avec succès")->with('information', $Informations);
    }
        
    function MesCours(Request $request) {
    $Informations = Utilisateur::find(Session::get('Id_Currente_User'));
    $cours = $Informations->coursInscrits()->paginate(10);
    return view('etudiant.MesCours', [
        "information" => $Informations, 
        "cours" => $cours
    ]);
    }
    
    function TousCours() {
        $Informations = Utilisateur::find(Session::get('Id_Currente_User'));
        $cours = Cours::orderBy('created_at', 'desc')->paginate(9);
        return view('etudiant.TousCours', ["information"=>$Informations, "cours"=>$cours]);
    }
}
