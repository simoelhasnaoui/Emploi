<?php

namespace App\Http\Controllers\Formateur;

use App\Http\Controllers\Controller;
use App\Models\Filiere;
use App\Models\Groupe;
use App\Models\Seance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $formateur = Auth::user()->formateur;
        $jours     = Seance::$jours;
        $creneaux  = Seance::$creneaux;
        $seances   = collect();

        // Week Navigation Logic
        $date = $request->query('week', Carbon::now()->toDateString());
        try {
            $currentDate = Carbon::parse($date);
        } catch (\Exception $e) {
            $currentDate = Carbon::now();
        }
        
        $startOfWeek = $currentDate->copy()->startOfWeek(Carbon::MONDAY);
        $endOfWeek = $startOfWeek->copy()->addDays(5); // Saturday

        $weekDates = [];
        foreach ($jours as $i => $j) {
            $weekDates[$j] = $startOfWeek->copy()->addDays($i)->toDateString();
        }

        if ($formateur) {
            $seances = Seance::with(['groupe.filiere', 'salle'])
                ->where('formateur_id', $formateur->id)
                ->whereBetween('date', [$startOfWeek->toDateString(), $endOfWeek->toDateString()])
                ->get()
                ->groupBy(['jour', 'creneau']);
        }

        if ($request->ajax()) {
            return view('partials.grille', compact(
                'formateur', 'jours', 'creneaux', 'seances', 'request',
                'startOfWeek', 'endOfWeek', 'weekDates', 'currentDate'
            ));
        }

        return view('formateur.dashboard', compact(
            'formateur', 'jours', 'creneaux', 'seances', 'request',
            'startOfWeek', 'endOfWeek', 'weekDates', 'currentDate'
        ));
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

        // Week Navigation Logic
        $date = $request->query('week', Carbon::now()->toDateString());
        try {
            $currentDate = Carbon::parse($date);
        } catch (\Exception $e) {
            $currentDate = Carbon::now();
        }
        
        $startOfWeek = $currentDate->copy()->startOfWeek(Carbon::MONDAY);
        $endOfWeek = $startOfWeek->copy()->addDays(5); // Saturday

        $weekDates = [];
        foreach ($jours as $i => $j) {
            $weekDates[$j] = $startOfWeek->copy()->addDays($i)->toDateString();
        }

        if ($request->filled('groupe_id')) {
            $seances = Seance::with(['formateur', 'salle'])
                ->where('groupe_id', $request->groupe_id)
                ->whereBetween('date', [$startOfWeek->toDateString(), $endOfWeek->toDateString()])
                ->get()
                ->groupBy(['jour', 'creneau']);
        }

        if ($request->ajax()) {
            return view('partials.grille', compact(
                'filieres', 'groupes', 'jours', 'creneaux', 'seances', 'request',
                'startOfWeek', 'endOfWeek', 'weekDates', 'currentDate'
            ));
        }

        return view('formateur.recherche', compact(
            'filieres', 'groupes', 'jours', 'creneaux', 'seances', 'request',
            'startOfWeek', 'endOfWeek', 'weekDates', 'currentDate'
        ));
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
