<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Salle;
use Illuminate\Http\Request;

class SalleController extends Controller
{
    public function index()
    {
        $salles = Salle::withCount('seances')->get();
        return view('admin.salles.index', compact('salles'));
    }

    public function create()
    {
        return view('admin.salles.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code'     => 'required|string|max:20|unique:salles',
            'type'     => 'required|in:SC,SM',
            'capacite' => 'required|integer|min:1|max:200',
        ]);

        Salle::create($request->all());
        return redirect()->route('admin.salles.index')->with('success', 'Salle créée avec succès.');
    }

    public function edit(Salle $salle)
    {
        return view('admin.salles.edit', compact('salle'));
    }

    public function update(Request $request, Salle $salle)
    {
        $request->validate([
            'code'     => 'required|string|max:20|unique:salles,code,' . $salle->id,
            'type'     => 'required|in:SC,SM',
            'capacite' => 'required|integer|min:1|max:200',
        ]);

        $salle->update($request->all());
        return redirect()->route('admin.salles.index')->with('success', 'Salle mise à jour.');
    }

    public function destroy(Salle $salle)
    {
        $salle->delete();
        return redirect()->route('admin.salles.index')->with('success', 'Salle supprimée.');
    }
}
