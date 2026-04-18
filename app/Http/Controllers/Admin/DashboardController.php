<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Filiere;
use App\Models\Formateur;
use App\Models\Groupe;
use App\Models\Salle;
use App\Models\Seance;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'filieres'   => Filiere::count(),
            'groupes'    => Groupe::count(),
            'formateurs' => Formateur::count(),
            'salles'     => Salle::count(),
            'seances'    => Seance::count(),
        ];

        $seancesRecentes = Seance::with(['groupe', 'formateur', 'salle'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'seancesRecentes'));
    }
}
