<?php

namespace App\Http\Controllers;

use App\Models\Classe;
use App\Models\Coefficient;
use App\Models\Matiere;
use Illuminate\Http\Request;

class CoefficientController extends Controller
{
    public function index(){
        $coefficients = Coefficient::all();
        $matieres = Matiere::all();
        $classes = Classe::all();
        return view('coefficients.index', [
            'coefficients' => $coefficients,
            'matieres' => $matieres,
            'classes' => $classes
        ]);
    }

    public function create(){
        $matieres = Matiere::all();
        $classes = Classe::all();
        return view('coefficients.create', ['matieres'=>$matieres], ['classes' => $classes]);
    }
    public function store(Request $request){
        $data = $request->validate([
            'id_matiere'=> 'required',
            'id_classe'=> 'required',
            'coef'=>'required'
        ]);
        $newData = Coefficient::create($data);

        return redirect(route('coef.index'));
    }


    public function getCoefficient($id_classe, $id_matiere)
    {
        $coefficient = Coefficient::where('id_classe', $id_classe)
                                  ->where('id_matiere', $id_matiere)
                                  ->first();

        return response()->json(['coef' => $coefficient ? $coefficient->coef : 0]);
    }
}
