<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Filiere;
use App\Models\Formateur;
use App\Models\Groupe;
use App\Models\Salle;
use App\Models\Seance;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class SeanceController extends Controller
{
    public function index(Request $request)
    {
        $filieres = Filiere::all();
        $formateurs = Formateur::all();
        $groupes = Groupe::with('filiere')->get();
        $salles = Salle::orderBy('type')->orderBy('code')->get();
        $jours = Seance::$jours;
        $creneaux = Seance::$creneaux;

        // Filtre
        $query = Seance::with(['groupe.filiere', 'formateur', 'salle']);
        if ($request->filled('groupe_id')) {
            $query->where('groupe_id', $request->groupe_id);
        }
        if ($request->filled('formateur_id')) {
            $query->where('formateur_id', $request->formateur_id);
        }

        $seances = $query->get()->groupBy(['jour', 'creneau']);

        $groupeSelectionne = $request->groupe_id ? Groupe::find($request->groupe_id) : null;
        $formateurSelectionne = $request->formateur_id ? Formateur::find($request->formateur_id) : null;

        return view('admin.seances.index', compact(
            'filieres',
            'formateurs',
            'groupes',
            'salles',
            'jours',
            'creneaux',
            'seances',
            'groupeSelectionne',
            'formateurSelectionne',
            'request'
        ));
    }

    public function create()
    {
        $groupes = Groupe::with('filiere')->get();
        $formateurs = Formateur::all();
        $salles = Salle::orderBy('type')->orderBy('code')->get();
        $jours = Seance::$jours;
        $creneaux = Seance::$creneaux;
        $types = ['Cours', 'TP', 'TD'];

        return view('admin.seances.create', compact('groupes', 'formateurs', 'salles', 'jours', 'creneaux', 'types'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'groupe_id' => 'required|exists:groupes,id',
            'formateur_id' => 'required|exists:formateurs,id',
            'salle_id' => 'required|exists:salles,id',
            'matiere' => 'required|string|max:255',
            'jour' => 'required|in:' . implode(',', Seance::$jours),
            'creneau' => 'required|integer|between:1,4',
            'type_seance' => 'required|in:Cours,TP,TD',
        ]);

        // Contrôle de conflits
        $conflits = $this->detecterConflits(
            $request->groupe_id,
            $request->formateur_id,
            $request->salle_id,
            $request->jour,
            $request->creneau
        );

        if (!empty($conflits)) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'errors' => $conflits], 422);
            }
            return back()->withInput()->withErrors(['conflit' => $conflits]);
        }

        $seance = Seance::create($request->all());

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true, 
                'message' => 'Séance planifiée avec succès.',
                'seance' => $seance
            ]);
        }

        return redirect()->route('admin.seances.index')->with('success', 'Séance planifiée avec succès.');
    }

    public function move(Request $request, Seance $seance)
    {
        $request->validate([
            'jour' => 'required|in:' . implode(',', Seance::$jours),
            'creneau' => 'required|integer|between:1,4',
        ]);

        $conflits = $this->detecterConflits(
            $seance->groupe_id,
            $seance->formateur_id,
            $seance->salle_id,
            $request->jour,
            $request->creneau,
            $seance->id
        );

        if (!empty($conflits)) {
            return response()->json([
                'success' => false,
                'errors' => $conflits
            ], 422);
        }

        $seance->update([
            'jour' => $request->jour,
            'creneau' => $request->creneau
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Séance déplacée avec succès.'
        ]);
    }

    public function destroy(Seance $seance)
    {
        $seance->delete();
        return back()->with('success', 'Séance supprimée.');
    }

    public function exportPdf(Request $request)
    {
        $groupes = Groupe::with('filiere')->get();
        $jours = Seance::$jours;
        $creneaux = Seance::$creneaux;

        $query = Seance::with(['groupe.filiere', 'formateur', 'salle']);
        if ($request->filled('groupe_id')) {
            $query->where('groupe_id', $request->groupe_id);
        }
        if ($request->filled('formateur_id')) {
            $query->where('formateur_id', $request->formateur_id);
        }

        $seances = $query->get()->groupBy(['jour', 'creneau']);
        $titre = 'Emploi du Temps';

        if ($request->filled('groupe_id')) {
            $g = Groupe::find($request->groupe_id);
            $titre .= ' — Groupe ' . $g?->code;
        }

        $pdf = Pdf::loadView('admin.seances.pdf', compact('jours', 'creneaux', 'seances', 'titre'))
            ->setOption('isRemoteEnabled', true)
            ->setPaper('a4', 'landscape');

        return $pdf->download('emploi_du_temps.pdf');
    }

    private function detecterConflits(int $groupeId, int $formateurId, int $salleId, string $jour, int $creneau, int $exceptId = null): array
    {
        $erreurs = [];

        $queryGroupe = Seance::where('groupe_id', $groupeId)->where('jour', $jour)->where('creneau', $creneau);
        $queryFormateur = Seance::where('formateur_id', $formateurId)->where('jour', $jour)->where('creneau', $creneau);
        $querySalle = Seance::where('salle_id', $salleId)->where('jour', $jour)->where('creneau', $creneau);

        if ($exceptId) {
            $queryGroupe->where('id', '!=', $exceptId);
            $queryFormateur->where('id', '!=', $exceptId);
            $querySalle->where('id', '!=', $exceptId);
        }

        if ($queryGroupe->exists()) {
            $erreurs[] = "⚠ Ce groupe a déjà une séance planifiée à ce créneau.";
        }
        if ($queryFormateur->exists()) {
            $erreurs[] = "⚠ Ce formateur a déjà une séance planifiée à ce créneau.";
        }
        if ($querySalle->exists()) {
            $erreurs[] = "⚠ Cette salle est déjà occupée à ce créneau.";
        }

        return $erreurs;
    }
}
