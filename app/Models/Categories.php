<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categories extends Model
{
    protected $table = 'categories';

    protected $fillable = [
        'code',
        'nom',
        'description',
        'couleur',
        'status',
    ];
    protected $guarded = ['id'];

    // Les relation entre eux
    public function cours()
    {
        return $this->hasMany(Cours::class, 'categorie', 'code');
    }

}
