<?php

namespace App\Http\Controllers;

use App\Models\Classe;
use App\Models\Etudiant;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(){
        $totalEtudiants = Etudiant::count();

        $etudiant_par_classe = Classe::withCount('etudiants')->get();

        // Préparer les données pour le graphique
        $labels = $etudiant_par_classe->pluck('nom')->toArray();
        $data = $etudiant_par_classe->pluck('etudiants_count')->toArray();

        return view('dashboard', compact('totalEtudiants', 'etudiant_par_classe', 'labels', 'data'));
    }
}
