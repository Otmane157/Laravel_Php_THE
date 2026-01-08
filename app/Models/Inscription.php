<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inscription extends Model
{
    protected $table = 'inscriptions';
    
    // Spécifier les clés étrangères personnalisées
    protected $foreignKey = 'coursId';
    protected $relatedKey = 'etudiantId';
    
    protected $fillable = [
        'coursId',
        'etudiantId',
        'dateInscription'
    ];
    
    // Relation avec le cours
    public function cours()
    {
        return $this->belongsTo(Cours::class, 'coursId', 'id');
    }
    
    // Relation avec l'étudiant
    public function etudiant()
    {
        return $this->belongsTo(Utilisateur::class, 'etudiantId', 'id');
    }
}