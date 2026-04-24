<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Filiere;
use App\Models\Formateur;
use App\Models\Groupe;
use App\Models\Salle;
use App\Models\Seance;
use App\Models\Module;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Carbon\Carbon;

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

        // Week Navigation Logic
        $date = $request->query('week', Carbon::now()->toDateString());
        try {
            $currentDate = Carbon::parse($date);
        } catch (\Exception $e) {
            $currentDate = Carbon::now();
        }
        
        $startOfWeek = $currentDate->copy()->startOfWeek(Carbon::MONDAY);
        $endOfWeek = $startOfWeek->copy()->addDays(5); // Saturday

        // Generate map of DayName => DateString
        $weekDates = [];
        foreach ($jours as $i => $j) {
            $weekDates[$j] = $startOfWeek->copy()->addDays($i)->toDateString();
        }

        // Filter by week dates
        $query = Seance::with(['groupe.filiere', 'formateur', 'salle'])
            ->whereBetween('date', [$startOfWeek->toDateString(), $endOfWeek->toDateString()]);

        if ($request->filled('groupe_id')) {
            $query->where('groupe_id', $request->groupe_id);
        }
        if ($request->filled('formateur_id')) {
            $query->where('formateur_id', $request->formateur_id);
        }

        $seances = $query->get()->groupBy(['jour', 'creneau']);

        $groupeSelectionne = $request->groupe_id ? Groupe::find($request->groupe_id) : null;
        $formateurSelectionne = $request->formateur_id ? Formateur::find($request->formateur_id) : null;

        if ($request->ajax()) {
            return view('partials.grille', compact(
                'jours', 'creneaux', 'seances', 'groupeSelectionne', 'formateurSelectionne', 'request',
                'startOfWeek', 'endOfWeek', 'weekDates', 'currentDate', 'groupes', 'formateurs', 'salles'
            ));
        }

        return view('admin.seances.index', compact(
            'filieres', 'formateurs', 'groupes', 'salles', 'jours', 'creneaux', 
            'seances', 'groupeSelectionne', 'formateurSelectionne', 'request',
            'startOfWeek', 'endOfWeek', 'weekDates', 'currentDate'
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
            'date' => 'required|date',
            'creneau' => 'required|integer|between:1,4',
            'type_seance' => 'required|in:Cours,TP,TD',
        ]);

        $jourName = $this->jourLibellePourDate($request->date);

        // Contrôle de conflits
        $conflits = $this->detecterConflits($request->date, (int) $request->creneau);

        if (!empty($conflits)) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'errors' => $conflits], 422);
            }
            return back()->withInput()->withErrors(['conflit' => $conflits]);
        }

        $seance = Seance::create(array_merge(
            $validated,
            ['jour' => $jourName]
        ));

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
            'date' => 'required|date',
            'creneau' => 'required|integer|between:1,4',
        ]);

        $jourName = $this->jourLibellePourDate($request->date);

        $conflits = $this->detecterConflits($request->date, (int) $request->creneau, $seance->id);

        if (!empty($conflits)) {
            return response()->json([
                'success' => false,
                'errors' => $conflits
            ], 422);
        }

        $seance->update([
            'date' => $request->date,
            'jour' => $jourName,
            'creneau' => $request->creneau
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Séance déplacée avec succès.'
        ]);
    }

    public function show(Seance $seance)
    {
        $seance->load(['groupe', 'formateur', 'salle']);
        return response()->json($seance);
    }

    public function update(Request $request, Seance $seance)
    {
        $request->validate([
            'groupe_id' => 'required|exists:groupes,id',
            'formateur_id' => 'required|exists:formateurs,id',
            'salle_id' => 'required|exists:salles,id',
            'matiere' => 'required|string',
            'type_seance' => 'required|in:Cours,TP,TD',
        ]);

        // Support for AJAX or full form submission
        $date = $request->input('date', $seance->date);
        $dateStr = Carbon::parse($date)->toDateString();
        $creneau = (int) $request->input('creneau', $seance->creneau);

        // Detect Conflicts
        $conflits = $this->detecterConflits($dateStr, $creneau, $seance->id);

        if (!empty($conflits)) {
            return response()->json(['success' => false, 'errors' => $conflits], 422);
        }

        $seance->update(array_merge(
            $request->only(['groupe_id', 'formateur_id', 'salle_id', 'matiere', 'type_seance']),
            [
                'date' => $dateStr,
                'creneau' => $creneau,
                'jour' => $this->jourLibellePourDate($dateStr),
            ]
        ));

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Séance mise à jour avec succès.',
                'seance' => $seance
            ]);
        }

        return back()->with('success', 'Séance mise à jour.');
    }

    public function destroy(Request $request, Seance $seance)
    {
        $seance->delete();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Séance supprimée avec succès.'
            ]);
        }

        return back()->with('success', 'Séance supprimée.');
    }

    public function exportPdf(Request $request)
    {
        $groupes = Groupe::with('filiere')->get();
        $jours = Seance::$jours;
        $creneaux = Seance::$creneaux;

        // Week logic for PDF
        $date = $request->query('week', Carbon::now()->toDateString());
        try {
            $currentDate = Carbon::parse($date);
        } catch (\Exception $e) {
            $currentDate = Carbon::now();
        }
        $startOfWeek = $currentDate->copy()->startOfWeek(Carbon::MONDAY);
        $endOfWeek = $startOfWeek->copy()->addDays(5);

        $query = Seance::with(['groupe.filiere', 'formateur', 'salle'])
            ->whereBetween('date', [$startOfWeek->toDateString(), $endOfWeek->toDateString()]);

        if ($request->filled('groupe_id')) {
            $query->where('groupe_id', $request->groupe_id);
        }
        if ($request->filled('formateur_id')) {
            $query->where('formateur_id', $request->formateur_id);
        }

        $seances = $query->get()->groupBy(['jour', 'creneau']);
        $titre = 'Emploi du Temps';
        $type = 'global';
        $formateur = null;

        if ($request->filled('groupe_id')) {
            $g = Groupe::find($request->groupe_id);
            $titre .= ' — Groupe ' . $g?->code;
            $type = 'groupe';
        }

        if ($request->filled('formateur_id')) {
            $formateur = Formateur::find($request->formateur_id);
            if ($formateur) {
                $titre .= ' — Formateur ' . $formateur->prenom . ' ' . $formateur->nom;
                $type = 'formateur';
            }
        }

        $pdf = Pdf::loadView('admin.seances.pdf', compact('jours', 'creneaux', 'seances', 'titre', 'startOfWeek', 'endOfWeek', 'type', 'formateur'))
            ->setOption('isRemoteEnabled', true)
            ->setPaper('a4', 'landscape');

        $filename = 'emploi_' . ($type === 'formateur' ? 'formateur_' . ($formateur->matricule ?? $formateur->id) : ($request->groupe_id ? 'groupe_' . $request->groupe_id : 'global')) . '_' . $startOfWeek->format('Y-W') . '.pdf';
        return $pdf->download($filename);
    }

    /**
     * Une case du planning = une séance : même date calendaire et même créneau (C1–C4).
     */
    private function detecterConflits(string $date, int $creneau, ?int $exceptId = null): array
    {
        $querySlot = Seance::where('date', $date)->where('creneau', $creneau);

        if ($exceptId !== null) {
            $querySlot->where('id', '!=', $exceptId);
        }

        if ($querySlot->exists()) {
            return ['⚠ Ce créneau est déjà occupé : une seule séance par case (date et créneau).'];
        }

        return [];
    }

    private function jourLibellePourDate(string $date): string
    {
        $carbonDate = Carbon::parse($date);
        $joursFr = [
            'Monday' => 'Lundi', 'Tuesday' => 'Mardi', 'Wednesday' => 'Mercredi',
            'Thursday' => 'Jeudi', 'Friday' => 'Vendredi', 'Saturday' => 'Samedi',
        ];

        return $joursFr[$carbonDate->englishDayOfWeek] ?? 'Lundi';
    }
}
