<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Examen extends Model
{
        protected $fillable = [
            'id_etudiant',
            'id_matiere',
            'trimestre',
            'note'
        ];

        public function etudiant_ao_aminy_model_examen(){
            return $this->belongsTo(Etudiant::class, 'id_etudiant');
        }

        public function matiere_ao_aminy_model_examen(){
            return $this->belongsTo(Matiere::class, 'id_matiere');
        }
}
