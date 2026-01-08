<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Utilisateur extends Model
{
    protected $table = 'utilisateurs'; 
    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'pwd',
        'role',
        'sexe',
        'dateNaissance'
    ];
    protected $guarded = [
        'id',
        'is_active'
    ];
    // Les relation entre eux
    public function coursEnseignes()
    {
        return $this->hasMany(Cours::class, 'enseignant', 'email')
                    ->where('role', 'prof');
    }

    public function inscriptions()
    {
        return $this->hasMany(Inscription::class, 'etudiantId')
                    ->where('role', '=', 'etudiant');
    }

    public function coursInscrits()
    {
        return $this->belongsToMany(Cours::class, 'inscriptions', 'etudiantId', 'coursId');
                    // ->withPivot('dateInscription');
    }
}
