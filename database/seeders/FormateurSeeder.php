<?php

namespace Database\Seeders;

use App\Models\Formateur;
use App\Models\User;
use Illuminate\Database\Seeder;

class FormateurSeeder extends Seeder
{
    public function run(): void
    {
        $specialites = [
            'Développement Digital',
            'Digital Design',
            'Infrastructure Digitale',
            'Intelligence Artificielle',
            'Langue Française',
            'Langue Anglaise',
            'Langue Arabe',
            'PIE',
            'Soft Skills'
        ];

        $data = [
            ['prenom' => 'Ahmed',   'nom' => 'Bennani',   'matricule' => 'F001', 'email' => 'a.bennani@dia.ma'],
            ['prenom' => 'Fatima',  'nom' => 'Ouali',     'matricule' => 'F002', 'email' => 'f.ouali@dia.ma'],
            ['prenom' => 'Karim',   'nom' => 'Idrissi',   'matricule' => 'F003', 'email' => 'k.idrissi@dia.ma'],
            ['prenom' => 'Nadia',   'nom' => 'Tazi',      'matricule' => 'F004', 'email' => 'n.tazi@dia.ma'],
            ['prenom' => 'Youssef', 'nom' => 'El Amri',   'matricule' => 'F005', 'email' => 'y.elamri@dia.ma'],
            ['prenom' => 'Leila',   'nom' => 'Chraibi',   'matricule' => 'F006', 'email' => 'l.chraibi@dia.ma'],
            ['prenom' => 'Omar',    'nom' => 'Bouhali',   'matricule' => 'F007', 'email' => 'o.bouhali@dia.ma'],
            ['prenom' => 'Hind',    'nom' => 'Mansouri',  'matricule' => 'F008', 'email' => 'h.mansouri@dia.ma'],
            ['prenom' => 'Rachid',  'nom' => 'Alaoui',    'matricule' => 'F009', 'email' => 'r.alaoui@dia.ma'],
            ['prenom' => 'Sana',    'nom' => 'El Fassi',  'matricule' => 'F010', 'email' => 's.elfassi@dia.ma'],
        ];

        foreach ($data as $index => $f) {
            $user = User::where('email', $f['email'])->first();
            Formateur::create([
                'user_id'    => $user?->id,
                'matricule'  => $f['matricule'],
                'nom'        => $f['nom'],
                'prenom'     => $f['prenom'],
                'email'      => $f['email'],
                'telephone'  => '06' . rand(10000000, 99999999),
                'specialite' => $specialites[$index % count($specialites)],
            ]);
        }
    }
}
