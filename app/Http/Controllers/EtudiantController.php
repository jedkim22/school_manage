<?php

namespace App\Http\Controllers;

use App\Models\Classe;
use App\Models\Etudiant;
use Illuminate\Http\Request;

class EtudiantController extends Controller{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $etudiants = Etudiant::when($search, function($query) use ($search) {
            return $query->where('nom', 'like', "%{$search}%")
                         ->orWhere('prenom', 'like', "%{$search}%")
                         ->orWhere('matricule', 'like', "%{$search}%");
        })->paginate(6);

        $classes = Classe::all();
        $etudiantToEdit = null; // Variable pour stocker l'étudiant à éditer

        // Si un étudiant est sélectionné pour l'édition, le récupérer
        if ($request->has('edit_id')) {
            $etudiantToEdit = Etudiant::find($request->input('edit_id'));
        }

        return view('etudiants.index', [
            'etudiants' => $etudiants,
            'classes' => $classes,
            'search' => $search,
            'etudiant' => $etudiantToEdit // Passer l'étudiant à éditer à la vue
        ]);
    }

    public function store(Request $request)
{
    $data = $request->validate([
        'matricule' => 'required|unique:etudiants,matricule',
        'nom' => 'required',
        'prenom' => 'required',
        'date_de_naissance' => 'required|date|before:today|after:2000-01-01',
        'adresse' => 'required',
        'id_classe' => 'required|exists:classes,id'
    ], [
        'matricule.unique' => 'Le matricule a déjà été pris. Veuillez en choisir un autre.',
        'date_de_naissance.after' => 'La date de naissance doit être une date après le 1er janvier 2000.',
    ]);

    Etudiant::create($data);
    return redirect(route('etudiants.index'));
}

public function update(Request $request, $id)
{
    $etudiant = Etudiant::findOrFail($id); // Récupérer l'étudiant par ID

    $data = $request->validate([
        'matricule' => 'required|unique:etudiants,matricule,' . $etudiant->id,
        'nom' => 'required',
        'prenom' => 'required',
        'date_de_naissance' => 'required|date|before:2010-01-01|after:2000-01-01',
        'adresse' => 'required',
        'id_classe' => 'required|exists:classes,id'
    ], [
        'matricule.unique' => 'Le matricule a déjà été pris. Veuillez en choisir un autre.',
        'date_de_naissance.after' => 'Trop agé ou trop petit pour etre accepté.',
    ]);

    $etudiant->update($data); // Mettre à jour l'étudiant
    return redirect(route('etudiants.index'))->with('success', 'L\'étudiant a été mis à jour avec succès.');
}

    public function destroy(Etudiant $etudiant) {
        try {
            $etudiant->examens()->delete();
            $etudiant->delete();
            return redirect()->route('etudiants.index')
                   ->with('success', 'Étudiant supprimé avec succès');
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors de la suppression');
        }
    }
}
