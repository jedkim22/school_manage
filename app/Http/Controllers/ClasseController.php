<?php

namespace App\Http\Controllers;

use App\Models\Classe;
use Illuminate\Http\Request;

class ClasseController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $edit_id = $request->input('edit_id');
        $classe = null;
        if ($edit_id) {
            $classe = Classe::find($edit_id);
        }
        $classes = Classe::when($search, function($query) use ($search) {
            return $query->where('nom', 'like', "%{$search}%");
        })->paginate(6);

        return view('classes.index', [
            'classes' => $classes,
            'search' => $search,
            'classe' => $classe,
        ]);
    }

    public function create()
    {
        return view('classes.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
        ]);

        Classe::create($data);
        return redirect(route('classes.index'));
    }

    public function edit($id)
    {
        $classe = Classe::findOrFail($id);
        return view('classes.edit', compact('classe'));
    }

    public function update(Request $request, $id)
    {
        $classe = Classe::findOrFail($id);
        $data = $request->validate([
            'nom' => 'required|string|max:255',
        ]);

        $classe->update($data);
        return redirect(route('classes.index'))->with('success', 'Classe updated successfully.');
    }

    public function destroy($id)
    {
        $classe = Classe::findOrFail($id);
        $classe->delete();
        return redirect(route('classes.index'))->with('success', 'Classe deleted successfully.');
    }
}
