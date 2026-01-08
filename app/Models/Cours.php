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
}
