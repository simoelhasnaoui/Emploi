<?php

namespace Database\Seeders;

use App\Models\Filiere;
use Illuminate\Database\Seeder;

class FiliereSeeder extends Seeder
{
    public function run(): void
    {
        $filieres = [
            // 1ère année
            ['nom' => 'Développement Digital',            'code' => 'DD1',   'niveau' => '1', 'option_name' => null],
            ['nom' => 'Infrastructure Digitale',          'code' => 'ID1',   'niveau' => '1', 'option_name' => null],
            ['nom' => 'Intelligence Artificielle',        'code' => 'IA1',   'niveau' => '1', 'option_name' => null],
            ['nom' => 'Cybersécurité',                    'code' => 'CS1',   'niveau' => '1', 'option_name' => null],
            // 2ème année — Spécialisations
            ['nom' => 'Développement Digital',            'code' => 'WFS2',  'niveau' => '2', 'option_name' => 'Web Full Stack'],
            ['nom' => 'Développement Digital',            'code' => 'MSG2',  'niveau' => '2', 'option_name' => 'Mobile & Smart Games'],
            ['nom' => 'Infrastructure Digitale',          'code' => 'ASIR2', 'niveau' => '2', 'option_name' => 'Administration Systèmes & Réseaux'],
            ['nom' => 'Intelligence Artificielle',        'code' => 'IAD2',  'niveau' => '2', 'option_name' => 'IA & Data Science'],
        ];

        foreach ($filieres as $f) {
            Filiere::create($f);
        }
    }
}
