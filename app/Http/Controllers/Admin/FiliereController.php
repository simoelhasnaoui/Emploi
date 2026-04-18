<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Filiere;
use Illuminate\Http\Request;

class FiliereController extends Controller
{
    public function index()
    {
        $filieres = Filiere::withCount('groupes')->get();
        return view('admin.filieres.index', compact('filieres'));
    }

    public function create()
    {
        return view('admin.filieres.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom'         => 'required|string|max:255',
            'code'        => 'required|string|max:20|unique:filieres',
            'niveau'      => 'required|in:1,2',
            'option_name' => 'nullable|string|max:255',
        ]);

        Filiere::create($request->all());
        return redirect()->route('admin.filieres.index')->with('success', 'Filière créée avec succès.');
    }

    public function edit(Filiere $filiere)
    {
        return view('admin.filieres.edit', compact('filiere'));
    }

    public function update(Request $request, Filiere $filiere)
    {
        $request->validate([
            'nom'         => 'required|string|max:255',
            'code'        => 'required|string|max:20|unique:filieres,code,' . $filiere->id,
            'niveau'      => 'required|in:1,2',
            'option_name' => 'nullable|string|max:255',
        ]);

        $filiere->update($request->all());
        return redirect()->route('admin.filieres.index')->with('success', 'Filière mise à jour.');
    }

    public function destroy(Filiere $filiere)
    {
        $filiere->delete();
        return redirect()->route('admin.filieres.index')->with('success', 'Filière supprimée.');
    }
}
