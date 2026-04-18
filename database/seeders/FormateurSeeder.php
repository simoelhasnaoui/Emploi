<?php

namespace Database\Seeders;

use App\Models\Formateur;
use App\Models\User;
use Illuminate\Database\Seeder;

class FormateurSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['prenom' => 'Ahmed',   'nom' => 'Bennani',   'matricule' => 'F001', 'specialite' => 'Développement Web',          'email' => 'a.bennani@dia.ma'],
            ['prenom' => 'Fatima',  'nom' => 'Ouali',     'matricule' => 'F002', 'specialite' => 'Base de Données',             'email' => 'f.ouali@dia.ma'],
            ['prenom' => 'Karim',   'nom' => 'Idrissi',   'matricule' => 'F003', 'specialite' => 'Réseaux & Systèmes',          'email' => 'k.idrissi@dia.ma'],
            ['prenom' => 'Nadia',   'nom' => 'Tazi',      'matricule' => 'F004', 'specialite' => 'Intelligence Artificielle',   'email' => 'n.tazi@dia.ma'],
            ['prenom' => 'Youssef', 'nom' => 'El Amri',   'matricule' => 'F005', 'specialite' => 'Cybersécurité',               'email' => 'y.elamri@dia.ma'],
            ['prenom' => 'Leila',   'nom' => 'Chraibi',   'matricule' => 'F006', 'specialite' => 'Mobile & IoT',                'email' => 'l.chraibi@dia.ma'],
            ['prenom' => 'Omar',    'nom' => 'Bouhali',   'matricule' => 'F007', 'specialite' => 'DevOps & Cloud',              'email' => 'o.bouhali@dia.ma'],
            ['prenom' => 'Hind',    'nom' => 'Mansouri',  'matricule' => 'F008', 'specialite' => 'Data Science',                'email' => 'h.mansouri@dia.ma'],
            ['prenom' => 'Rachid',  'nom' => 'Alaoui',    'matricule' => 'F009', 'specialite' => 'Mathématiques Appliquées',    'email' => 'r.alaoui@dia.ma'],
            ['prenom' => 'Sana',    'nom' => 'El Fassi',  'matricule' => 'F010', 'specialite' => 'Anglais Technique',           'email' => 's.elfassi@dia.ma'],
        ];

        foreach ($data as $f) {
            $user = User::where('email', $f['email'])->first();
            Formateur::create([
                'user_id'    => $user?->id,
                'matricule'  => $f['matricule'],
                'nom'        => $f['nom'],
                'prenom'     => $f['prenom'],
                'email'      => $f['email'],
                'telephone'  => '06' . rand(10000000, 99999999),
                'specialite' => $f['specialite'],
            ]);
        }
    }
}
