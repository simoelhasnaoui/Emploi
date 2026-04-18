<?php

namespace App\Http\Controllers\Formateur;

use App\Http\Controllers\Controller;
use App\Models\Filiere;
use App\Models\Groupe;
use App\Models\Seance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $formateur = Auth::user()->formateur;
        $jours     = Seance::$jours;
        $creneaux  = Seance::$creneaux;
        $seances   = collect();

        if ($formateur) {
            $seances = Seance::with(['groupe.filiere', 'salle'])
                ->where('formateur_id', $formateur->id)
                ->get()
                ->groupBy(['jour', 'creneau']);
        }

        return view('formateur.dashboard', compact('formateur', 'jours', 'creneaux', 'seances'));
    }

    public function recherche(Request $request)
    {
        $filieres = Filiere::all();
        $groupes  = $request->filled('filiere_id')
            ? Groupe::where('filiere_id', $request->filiere_id)->get()
            : collect();

        $jours    = Seance::$jours;
        $creneaux = Seance::$creneaux;
        $seances  = collect();

        if ($request->filled('groupe_id')) {
            $seances = Seance::with(['formateur', 'salle'])
                ->where('groupe_id', $request->groupe_id)
                ->get()
                ->groupBy(['jour', 'creneau']);
        }

        return view('formateur.recherche', compact('filieres', 'groupes', 'jours', 'creneaux', 'seances', 'request'));
    }

    public function profil()
    {
        $formateur = Auth::user()->formateur;
        return view('formateur.profil', compact('formateur'));
    }

    public function updateProfil(Request $request)
    {
        $formateur = Auth::user()->formateur;

        $request->validate([
            'telephone'  => 'nullable|string|max:20',
            'specialite' => 'nullable|string|max:255',
        ]);

        $formateur?->update($request->only(['telephone', 'specialite']));
        return back()->with('success', 'Profil mis à jour.');
    }
}
