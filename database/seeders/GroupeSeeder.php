<?php

namespace Database\Seeders;

use App\Models\Filiere;
use App\Models\Groupe;
use Illuminate\Database\Seeder;

class GroupeSeeder extends Seeder
{
    public function run(): void
    {
        $groupes = [
            // 1ère année (2 groupes par filière)
            ['code' => 'DD1-G1', 'filiere_code' => 'DD1', 'annee' => '1'],
            ['code' => 'DD1-G2', 'filiere_code' => 'DD1', 'annee' => '1'],
            ['code' => 'ID1-G1', 'filiere_code' => 'ID1', 'annee' => '1'],
            ['code' => 'ID1-G2', 'filiere_code' => 'ID1', 'annee' => '1'],
            ['code' => 'IA1-G1', 'filiere_code' => 'IA1', 'annee' => '1'],
            ['code' => 'CS1-G1', 'filiere_code' => 'CS1', 'annee' => '1'],
            // 2ème année spécialisations
            ['code' => 'WFS2-G1', 'filiere_code' => 'WFS2',  'annee' => '2'],
            ['code' => 'WFS2-G2', 'filiere_code' => 'WFS2',  'annee' => '2'],
            ['code' => 'MSG2-G1', 'filiere_code' => 'MSG2',  'annee' => '2'],
            ['code' => 'ASIR2-G1','filiere_code' => 'ASIR2', 'annee' => '2'],
            ['code' => 'IAD2-G1', 'filiere_code' => 'IAD2',  'annee' => '2'],
            ['code' => 'IAD2-G2', 'filiere_code' => 'IAD2',  'annee' => '2'],
        ];

        foreach ($groupes as $g) {
            $filiere = Filiere::where('code', $g['filiere_code'])->first();
            if ($filiere) {
                Groupe::create([
                    'code'       => $g['code'],
                    'filiere_id' => $filiere->id,
                    'annee'      => $g['annee'],
                ]);
            }
        }
    }
}
