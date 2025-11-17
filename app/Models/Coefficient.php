<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coefficient extends Model
{
    protected $fillable = [
        'id_matiere',
        'id_classe',
        'coef'
    ];

    public function matiere_ao_aminy_model_coefficient(){
        return $this->belongsTo(Matiere::class, 'id_matiere');
    }
    public function classe_ao_aminy_model_coefficient(){
        return $this->belongsTo(Classe::class, 'id_classe');
    }
}
