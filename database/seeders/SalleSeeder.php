<?php

namespace Database\Seeders;

use App\Models\Salle;
use Illuminate\Database\Seeder;

class SalleSeeder extends Seeder
{
    public function run(): void
    {
        // 6 Salles de Cours
        for ($i = 1; $i <= 6; $i++) {
            Salle::create([
                'code'     => 'SC-' . str_pad($i, 2, '0', STR_PAD_LEFT),
                'type'     => 'SC',
                'capacite' => 35,
            ]);
        }

        // 10 Salles Multimédia
        for ($i = 1; $i <= 10; $i++) {
            Salle::create([
                'code'     => 'SM-' . str_pad($i, 2, '0', STR_PAD_LEFT),
                'type'     => 'SM',
                'capacite' => 25,
            ]);
        }
    }
}
