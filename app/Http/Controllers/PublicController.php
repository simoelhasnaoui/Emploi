<?php

namespace App\Http\Controllers;

use App\Models\Filiere;
use App\Models\Groupe;
use App\Models\Seance;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function index(Request $request)
    {
        $filieres = Filiere::all();
        $groupes  = $request->filled('filiere_id')
            ? Groupe::where('filiere_id', $request->filiere_id)->get()
            : collect();

        $jours    = Seance::$jours;
        $creneaux = Seance::$creneaux;
        $seances  = collect();

        if ($request->filled('groupe_id')) {
            $seances = Seance::with(['formateur', 'salle', 'groupe'])
                ->where('groupe_id', $request->groupe_id)
                ->get()
                ->groupBy(['jour', 'creneau']);
        }

        return view('public.index', compact('filieres', 'groupes', 'jours', 'creneaux', 'seances', 'request'));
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

        $jours    = Seance::$jours;
        $creneaux = Seance::$creneaux;

        $groupe = Groupe::with('filiere')->findOrFail($request->groupe_id);

        $seances = Seance::with(['groupe.filiere', 'formateur', 'salle'])
            ->where('groupe_id', $groupe->id)
            ->get()
            ->groupBy(['jour', 'creneau']);

        $titre = 'Emploi du Temps — Groupe ' . $groupe->code;

        $pdf = Pdf::loadView('admin.seances.pdf', compact('jours', 'creneaux', 'seances', 'titre'))
            ->setOption('isRemoteEnabled', true)
            ->setPaper('a4', 'landscape');

        return $pdf->download('emploi_du_temps_' . $groupe->code . '.pdf');
    }
}
