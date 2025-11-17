<?php

namespace App\Http\Controllers;

use App\Models\Classe;
use App\Models\Etudiant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(){
        $user = Auth::user();

        if ($user->role === 'admin') {
            $totalEtudiants = Etudiant::count();
            $etudiant_par_classe = Classe::withCount('etudiants')->get();

            // Préparer les données pour le graphique
            $labels = $etudiant_par_classe->pluck('nom')->toArray();
            $data = $etudiant_par_classe->pluck('etudiants_count')->toArray();

            return view('dashboard', compact('totalEtudiants', 'etudiant_par_classe', 'labels', 'data'));
        } else {
            // Pour les enseignants, afficher seulement les statistiques de leur classe
            $totalEtudiants = Etudiant::where('id_classe', $user->classe_id)->count();
            $etudiant_par_classe = Classe::where('id', $user->classe_id)->withCount('etudiants')->get();

            // Préparer les données pour le graphique
            $labels = $etudiant_par_classe->pluck('nom')->toArray();
            $data = $etudiant_par_classe->pluck('etudiants_count')->toArray();

            return view('dashboard', compact('totalEtudiants', 'etudiant_par_classe', 'labels', 'data'));
        }
    }
}
