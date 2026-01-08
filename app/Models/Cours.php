<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cours extends Model
{
    protected $table = 'cours';

    protected $fillable = [
        'code',
        'titre',
        'categorie',
        'duree',
        'prix',
        'note',
        'description',
        'enseignantId'
    ];
    protected $guarded = ['id'];

    // Relation avec l'enseignant
    public function enseignant()
    {
        return $this->belongsTo(Utilisateur::class, 'enseignantId', 'id')
                    ->where('role', 'prof');
    }

    // Relation avec les inscriptions
    public function inscriptions()
    {
        return $this->hasMany(Inscription::class, 'coursId', 'id');
    }

    // Relation avec les étudiants via les inscriptions
    public function etudiants()
    {
        return $this->belongsToMany(
            Utilisateur::class, 
            'inscriptions',  // Table pivot
            'coursId',       
            'etudiantId'     
        )
        ->where('role', 'etudiant')
        ->withPivot('dateInscription');
    }
}