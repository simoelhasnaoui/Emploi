<?php

namespace App\Http\Controllers\Formateur;

use App\Http\Controllers\Controller;
use App\Models\Filiere;
use App\Models\Groupe;
use App\Models\Seance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $formateur = Auth::user()->formateur;
        $jours = Seance::$jours;
        $creneaux = Seance::$creneaux;
        $seances = collect();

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
                'formateur',
                'jours',
                'creneaux',
                'seances',
                'request',
                'startOfWeek',
                'endOfWeek',
                'weekDates',
                'currentDate'
            ));
        }

        return view('formateur.dashboard', compact(
            'formateur',
            'jours',
            'creneaux',
            'seances',
            'request',
            'startOfWeek',
            'endOfWeek',
            'weekDates',
            'currentDate'
        ));
    }

    public function recherche(Request $request)
    {
        $filieres = Filiere::all();
        $groupes = $request->filled('filiere_id')
            ? Groupe::where('filiere_id', $request->filiere_id)->get()
            : collect();
        $formateurs = \App\Models\Formateur::all();

        $jours = Seance::$jours;
        $creneaux = Seance::$creneaux;
        $seances = collect();
        $groupeSelectionne = null;
        $formateurSelectionne = null;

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

        if ($request->filled('groupe_id') || $request->filled('formateur_id')) {
            $query = Seance::with(['formateur', 'salle', 'groupe.filiere'])
                ->whereBetween('date', [$startOfWeek->toDateString(), $endOfWeek->toDateString()]);

            if ($request->filled('groupe_id')) {
                $query->where('groupe_id', $request->groupe_id);
                $groupeSelectionne = Groupe::find($request->groupe_id);
            }
            if ($request->filled('formateur_id')) {
                $query->where('formateur_id', $request->formateur_id);
                $formateurSelectionne = \App\Models\Formateur::find($request->formateur_id);
            }

            $seances = $query->get()->groupBy(['jour', 'creneau']);
        }

        if ($request->ajax()) {
            return view('partials.grille', compact(
                'filieres', 'groupes', 'formateurs', 'jours', 'creneaux', 'seances', 'request',
                'groupeSelectionne', 'formateurSelectionne',
                'startOfWeek', 'endOfWeek', 'weekDates', 'currentDate'
            ));
        }

        return view('formateur.recherche', compact(
            'filieres', 'groupes', 'formateurs', 'jours', 'creneaux', 'seances', 'request',
            'groupeSelectionne', 'formateurSelectionne',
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
            'telephone' => 'nullable|string|max:20',
            'specialite' => 'nullable|string|max:255',
        ]);

        $formateur?->update($request->only(['telephone', 'specialite']));
        return back()->with('success', 'Profil mis à jour.');
    }

    public function exportPdf(Request $request)
    {
        // 1. Context Detection
        $groupeId = $request->query('groupe_id');
        $targetFormateurId = $request->query('formateur_id');
        
        // Default to self
        $formateur = Auth::user()->formateur;
        $type = 'formateur';
        $titre = "Mon Planning";

        // 2. Week logic
        $date = $request->query('week', Carbon::now()->toDateString());
        try {
            $currentDate = Carbon::parse($date);
        } catch (\Exception $e) {
            $currentDate = Carbon::now();
        }
        $startOfWeek = $currentDate->copy()->startOfWeek(Carbon::MONDAY);
        $endOfWeek = $startOfWeek->copy()->addDays(5);

        $jours = Seance::$jours;
        $creneaux = Seance::$creneaux;

        // 3. Data Loading based on Context
        if ($targetFormateurId) {
            $targetF = \App\Models\Formateur::find($targetFormateurId);
            if ($targetF) {
                $formateur = $targetF;
                $titre = $formateur->prenom . ' ' . $formateur->nom;
            }
        } elseif ($groupeId) {
            $groupeSelectionne = Groupe::find($groupeId);
            if ($groupeSelectionne) {
                $type = 'groupe';
                $formateur = null; 
                $titre = "GROUPE: " . $groupeSelectionne->code;
            }
        }

        $query = Seance::with(['formateur', 'salle', 'groupe.filiere'])
            ->whereBetween('date', [$startOfWeek->toDateString(), $endOfWeek->toDateString()]);

        if ($type === 'groupe' && isset($groupeSelectionne)) {
            $query->where('groupe_id', $groupeSelectionne->id);
        } else {
            $query->where('formateur_id', $formateur->id);
        }

        $seances = $query->get()->groupBy(['jour', 'creneau']);

        // 4. Generation
        $pdf = Pdf::loadView('admin.seances.pdf', compact('jours', 'creneaux', 'seances', 'titre', 'startOfWeek', 'endOfWeek', 'type', 'formateur'))
            ->setOption('isRemoteEnabled', true)
            ->setPaper('a4', 'landscape');

        $filename = 'export_emploi_' . ($type === 'groupe' ? 'groupe' : 'formateur') . '_' . $startOfWeek->format('Y-W') . '.pdf';
        return $pdf->download($filename);
    }
}
