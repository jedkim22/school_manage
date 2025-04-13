<?php

namespace App\Http\Controllers;

use App\Models\Classe;
use Illuminate\Http\Request;

class ClasseController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $classes = Classe::when($search, function($query) use ($search) {
            return $query->where('nom', 'like', "%{$search}%");
        })->paginate(6);

        return view('classes.index', [
            'classes' => $classes,
            'search' => $search,
        ]);
    }

    public function create()
    {
        return view('classes.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Classe::create($data);
        return redirect(route('classe.index'));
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
            'name' => 'required|string|max:255',
        ]);

        $classe->update($data);
        return redirect(route('classe.index'))->with('success', 'Classe updated successfully.');
    }

    public function destroy($id)
    {
        $classe = Classe::findOrFail($id);
        $classe->delete();
        return redirect(route('classe.index'))->with('success', 'Classe deleted successfully.');
    }
}
