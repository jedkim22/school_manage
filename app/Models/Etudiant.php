<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Etudiant extends Model
{
    protected $fillable = [
        'matricule',
        'nom',
        'prenom',
        'date_de_naissance',
        'adresse',
        'id_classe'
    ];

    public function classe(){
        return $this->belongsTo(Classe::class, 'id_classe');
    }

    public function examens(){
        return $this->hasMany(Examen::class, 'id_etudiant');
    }
}
