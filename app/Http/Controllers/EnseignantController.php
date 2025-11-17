<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Matiere;
use App\Models\Classe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class EnseignantController extends Controller
{
    public function index()
    {
        $enseignants = User::where('role', 'enseignant')->with(['matiere', 'classe'])->get();
        return view('enseignants.index', compact('enseignants'));
    }

    public function create()
    {
        $matieres = Matiere::all();
        $classes = Classe::all();
        return view('enseignants.create', compact('matieres', 'classes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'matiere_id' => 'required|exists:matieres,id',
            'classe_id' => 'required|exists:classes,id',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'enseignant',
            'matiere_id' => $request->matiere_id,
            'classe_id' => $request->classe_id,
        ]);

        return redirect()->route('enseignants.index')->with('success', 'Enseignant créé avec succès.');
    }

    public function edit(User $enseignant)
    {
        $matieres = Matiere::all();
        $classes = Classe::all();
        return view('enseignants.edit', compact('enseignant', 'matieres', 'classes'));
    }

    public function update(Request $request, User $enseignant)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $enseignant->id,
            'matiere_id' => 'required|exists:matieres,id',
            'classe_id' => 'required|exists:classes,id',
        ]);

        $enseignant->update([
            'name' => $request->name,
            'email' => $request->email,
            'matiere_id' => $request->matiere_id,
            'classe_id' => $request->classe_id,
        ]);

        return redirect()->route('enseignants.index')->with('success', 'Enseignant mis à jour avec succès.');
    }

    public function destroy(User $enseignant)
    {
        $enseignant->delete();
        return redirect()->route('enseignants.index')->with('success', 'Enseignant supprimé avec succès.');
    }
}
