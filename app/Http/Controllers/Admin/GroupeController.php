<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Filiere;
use App\Models\Groupe;
use Illuminate\Http\Request;

class GroupeController extends Controller
{
    public function index()
    {
        $groupes = Groupe::with('filiere')->withCount('seances', 'stagiaires')->get();
        return view('admin.groupes.index', compact('groupes'));
    }

    public function create()
    {
        $filieres = Filiere::all();
        return view('admin.groupes.create', compact('filieres'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'code'       => 'required|string|max:20|unique:groupes',
            'filiere_id' => 'required|exists:filieres,id',
            'annee'      => 'required|in:1,2',
        ]);

        Groupe::create($request->all());
        return redirect()->route('admin.groupes.index')->with('success', 'Groupe créé avec succès.');
    }

    public function edit(Groupe $groupe)
    {
        $filieres = Filiere::all();
        return view('admin.groupes.edit', compact('groupe', 'filieres'));
    }

    public function update(Request $request, Groupe $groupe)
    {
        $request->validate([
            'code'       => 'required|string|max:20|unique:groupes,code,' . $groupe->id,
            'filiere_id' => 'required|exists:filieres,id',
            'annee'      => 'required|in:1,2',
        ]);

        $groupe->update($request->all());
        return redirect()->route('admin.groupes.index')->with('success', 'Groupe mis à jour.');
    }

    public function destroy(Groupe $groupe)
    {
        $groupe->delete();
        return redirect()->route('admin.groupes.index')->with('success', 'Groupe supprimé.');
    }
}
