<?php

namespace Database\Seeders;

use App\Models\Formateur;
use App\Models\Groupe;
use App\Models\Salle;
use App\Models\Seance;
use Illuminate\Database\Seeder;

class SeanceSeeder extends Seeder
{
    public function run(): void
    {
        $groupe   = Groupe::where('code', 'DEVOWFS201')->first();
        $formateur = Formateur::where('matricule', 'F001')->first();
        $salle    = Salle::where('code', 'SM-01')->first();

        if (!$groupe || !$formateur || !$salle) return;

        $seances = [
            ['jour' => 'Lundi',    'creneau' => 1, 'matiere' => 'Laravel Framework',     'type_seance' => 'Cours'],
            ['jour' => 'Lundi',    'creneau' => 2, 'matiere' => 'Base de Données',        'type_seance' => 'TP'],
            ['jour' => 'Mardi',    'creneau' => 1, 'matiere' => 'API REST',               'type_seance' => 'Cours'],
            ['jour' => 'Mercredi', 'creneau' => 3, 'matiere' => 'Anglais Technique',      'type_seance' => 'TD'],
            ['jour' => 'Jeudi',    'creneau' => 2, 'matiere' => 'Projet de Fin d\'Études','type_seance' => 'TD'],
        ];

        foreach ($seances as $s) {
            Seance::create([
                'groupe_id'    => $groupe->id,
                'formateur_id' => $formateur->id,
                'salle_id'     => $salle->id,
                'matiere'      => $s['matiere'],
                'jour'         => $s['jour'],
                'creneau'      => $s['creneau'],
                'type_seance'  => $s['type_seance'],
            ]);
        }
    }
}
