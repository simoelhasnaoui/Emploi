<?php

namespace App\Http\Controllers;

use App\Models\Filiere;
use App\Models\Groupe;
use App\Models\Seance;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PublicController extends Controller
{
    public function index(Request $request)
    {
        $filieres = Filiere::all();
        $groupes = $request->filled('filiere_id')
            ? Groupe::where('filiere_id', $request->filiere_id)->get()
            : collect();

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
        if ($request->filled('groupe_id')) {
            $seances = Seance::with(['formateur', 'salle', 'groupe'])
                ->where('groupe_id', $request->groupe_id)
                ->whereBetween('date', [$startOfWeek->toDateString(), $endOfWeek->toDateString()])
                ->get()
                ->groupBy(['jour', 'creneau']);
        }

        if ($request->ajax()) {
            return view('partials.grille', compact(
                'jours',
                'creneaux',
                'seances',
                'request',
                'startOfWeek',
                'endOfWeek',
                'weekDates',
                'currentDate',
                'groupes'
            ));
        }

        return view('public.index', compact(
            'filieres',
            'groupes',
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

    public function getGroupes(Request $request)
    {
        $groupes = Groupe::where('filiere_id', $request->filiere_id)->get(['id', 'code']);
        return response()->json($groupes);
    }

    public function getModules(Request $request)
    {
        $modules = \App\Models\Module::where('filiere_id', $request->filiere_id)->get(['id', 'code', 'nom']);
        return response()->json($modules);
    }

    public function exportPdf(Request $request)
    {
        abort_unless($request->filled('groupe_id'), 404);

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

        $groupe = Groupe::with('filiere')->findOrFail($request->groupe_id);

        $seances = Seance::with(['groupe.filiere', 'formateur', 'salle'])
            ->where('groupe_id', $groupe->id)
            ->whereBetween('date', [$startOfWeek->toDateString(), $endOfWeek->toDateString()])
            ->get()
            ->groupBy(['jour', 'creneau']);

        $titre = 'Emploi du Temps — Groupe ' . $groupe->code;

        $pdf = Pdf::loadView('admin.seances.pdf', compact('jours', 'creneaux', 'seances', 'titre', 'startOfWeek', 'endOfWeek'))
            ->setOption('isRemoteEnabled', true)
            ->setPaper('a4', 'landscape');

        return $pdf->download('emploi_' . $groupe->code . '_' . $startOfWeek->format('Y-W') . '.pdf');
    }
}
