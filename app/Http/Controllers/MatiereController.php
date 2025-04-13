<?php

namespace App\Http\Controllers;

use App\Models\Matiere;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class MatiereController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $matieres = Matiere::when($search, function($query) use ($search) {
            return $query->where('nom', 'like', "%{$search}%");
        })->paginate(6);

        $matiereToEdit = null;

        if ($request->has('edit_id')) {
            $matiereToEdit = Matiere::find($request->input('edit_id'));
        }

        return view('matieres.index', [
            'matieres' => $matieres,
            'search' => $search,
            'matiere' => $matiereToEdit
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|unique:matieres,nom'
        ]);

        Matiere::create($data);
        return redirect(route('matiere.index'));
    }

    public function update(Request $request, $id)
    {
        $matiere = Matiere::findOrFail($id);

        $data = $request->validate([
            'nom' => 'required|unique:matieres,nom,' . $matiere->id
        ]);

        $matiere->update($data);
        return redirect(route('matiere.index'))->with('success', 'La matière a été mise à jour avec succès.');
    }

    public function destroy($id)
    {
        $matiere = Matiere::findOrFail($id);
        $matiere->coefficients()->delete();
        $matiere->delete();

        return redirect()->route('matiere.index')->with('success', 'La matière a été supprimée avec succès.');
    }
}
