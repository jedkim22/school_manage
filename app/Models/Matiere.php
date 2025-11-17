<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Matiere extends Model
{
    protected $fillable = [
        'nom'
    ];

    public function coefficients(){
        return $this->hasMany(Coefficient::class, 'id_matiere');
    }

    public function users(){
        return $this->hasMany(User::class);
    }
}
