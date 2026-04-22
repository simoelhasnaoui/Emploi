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
            // 1ère année
            ['code' => 'DEV101', 'filiere_code' => 'DEV1', 'annee' => '1'],
            ['code' => 'DEV102', 'filiere_code' => 'DEV1', 'annee' => '1'],
            ['code' => 'DEV103', 'filiere_code' => 'DEV1', 'annee' => '1'],
            ['code' => 'DEV104', 'filiere_code' => 'DEV1', 'annee' => '1'],
            ['code' => 'DEV105', 'filiere_code' => 'DEV1', 'annee' => '1'],
            ['code' => 'DEV106', 'filiere_code' => 'DEV1', 'annee' => '1'],
            
            ['code' => 'DES101', 'filiere_code' => 'DES1', 'annee' => '1'],
            ['code' => 'DES102', 'filiere_code' => 'DES1', 'annee' => '1'],
            ['code' => 'DES103', 'filiere_code' => 'DES1', 'annee' => '1'],
            ['code' => 'DES104', 'filiere_code' => 'DES1', 'annee' => '1'],
            
            ['code' => 'AI101', 'filiere_code' => 'AI1', 'annee' => '1'],
            ['code' => 'AI102', 'filiere_code' => 'AI1', 'annee' => '1'],
            
            ['code' => 'ID101', 'filiere_code' => 'ID1', 'annee' => '1'],
            ['code' => 'ID102', 'filiere_code' => 'ID1', 'annee' => '1'],
            ['code' => 'ID103', 'filiere_code' => 'ID1', 'annee' => '1'],
            ['code' => 'ID104', 'filiere_code' => 'ID1', 'annee' => '1'],

            // 2ème année spécialisations
            ['code' => 'DESOUX201', 'filiere_code' => 'DESOUX',  'annee' => '2'],
            ['code' => 'DESOUI201', 'filiere_code' => 'DESOUI',  'annee' => '2'],
            
            ['code' => 'DEVOAM201', 'filiere_code' => 'DEVOAM',  'annee' => '2'],
            ['code' => 'DEVOAM202', 'filiere_code' => 'DEVOAM',  'annee' => '2'],
            
            ['code' => 'DEVOWFS201', 'filiere_code' => 'DEVOWFS',  'annee' => '2'],
            ['code' => 'DEVOWFS202', 'filiere_code' => 'DEVOWFS',  'annee' => '2'],
            ['code' => 'DEVOWFS203', 'filiere_code' => 'DEVOWFS',  'annee' => '2'],
            ['code' => 'DEVOWFS204', 'filiere_code' => 'DEVOWFS',  'annee' => '2'],
            ['code' => 'DEVOWFS205', 'filiere_code' => 'DEVOWFS',  'annee' => '2'],
            
            ['code' => 'IAOADA201', 'filiere_code' => 'IAOADA',  'annee' => '2'],
            ['code' => 'IAODC201', 'filiere_code' => 'IAODC',  'annee' => '2'],
            
            ['code' => 'IDOCS201', 'filiere_code' => 'IDOCS',  'annee' => '2'],
            ['code' => 'IDOCS202', 'filiere_code' => 'IDOCS',  'annee' => '2'],
            
            ['code' => 'IDOSR201', 'filiere_code' => 'IDOSR',  'annee' => '2'],
            ['code' => 'IDOSR202', 'filiere_code' => 'IDOSR',  'annee' => '2'],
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
