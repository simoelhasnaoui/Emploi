<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name'     => 'Administrateur',
            'email'    => 'admin@dia.ma',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // Formateurs
        $formateurs = [
            ['name' => 'Ahmed Bennani',    'email' => 'a.bennani@dia.ma'],
            ['name' => 'Fatima Ouali',     'email' => 'f.ouali@dia.ma'],
            ['name' => 'Karim Idrissi',    'email' => 'k.idrissi@dia.ma'],
            ['name' => 'Nadia Tazi',       'email' => 'n.tazi@dia.ma'],
            ['name' => 'Youssef El Amri',  'email' => 'y.elamri@dia.ma'],
        ];

        foreach ($formateurs as $f) {
            User::create([
                'name'     => $f['name'],
                'email'    => $f['email'],
                'password' => Hash::make('password'),
                'role'     => 'formateur',
            ]);
        }

        // Stagiaires
        $stagiaires = [
            ['name' => 'Imane Fritel',    'email' => 'imane.f@etud.dia.ma'],
            ['name' => 'Mohamed Saidi',   'email' => 'med.s@etud.dia.ma'],
            ['name' => 'Sara Bouzidi',    'email' => 'sara.b@etud.dia.ma'],
            ['name' => 'Hamza El Alami',  'email' => 'hamza.a@etud.dia.ma'],
            ['name' => 'Dounia Kassimi',  'email' => 'dounia.k@etud.dia.ma'],
        ];

        foreach ($stagiaires as $s) {
            User::create([
                'name'     => $s['name'],
                'email'    => $s['email'],
                'password' => Hash::make('password'),
                'role'     => 'stagiaire',
            ]);
        }
    }
}
