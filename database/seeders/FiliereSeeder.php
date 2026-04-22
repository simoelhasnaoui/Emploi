<?php

namespace Database\Seeders;

use App\Models\Filiere;
use App\Models\Module;
use Illuminate\Database\Seeder;

class FiliereSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nom' => 'Développement Digital',
                'opt' => null,
                'niveau' => '1',
                'code' => 'DEV1',
                'modules' => [
                    'EGTS101' => 'Arabe',
                    'EGTS102' => 'Français',
                    'EGTS103' => 'Anglais technique',
                    'EGTS104' => 'Culture entrepreneuriale-Partie 1',
                    'EGTS105' => 'Compétences comportementales et sociales',
                    'EGTS108' => 'Entrepreneuriat-PIE 1',
                    'EGTSA106' => 'Culture et techniques avancées du numérique',
                    'M101' => 'Se situer au regard du métier et de la démarche de formation',
                    'M102' => 'Acquérir les bases de l’algorithmique',
                    'M103' => 'Programmer en Orienté Objet',
                    'M104' => 'Développer des sites web statiques',
                    'M105' => 'Programmer en JavaScript',
                    'M106' => 'Manipuler des bases de données',
                    'M107' => 'Développer des sites web dynamiques',
                    'M108' => 'S’initier à la sécurité des systèmes d’information',
                ]
            ],
            [
                'nom' => 'Digital Design',
                'opt' => null,
                'niveau' => '1',
                'code' => 'DES1',
                'modules' => [
                    'EGTS101' => 'Arabe',
                    'EGTS102' => 'Français',
                    'EGTS103' => 'Anglais technique',
                    'EGTS104' => 'Culture entrepreneuriale',
                    'EGTS105' => 'Compétences comportementales',
                    'EGTS108' => 'Entrepreneuriat-PIE 1',
                    'EGTSA106' => 'Culture et techniques avancées du numérique',
                    'M101' => 'Métier et formation en digital design',
                    'M102' => 'Enjeux digitaux chez l’utilisateur',
                    'M103' => 'Règles du graphisme dans les solutions digitales',
                    'M104' => 'Contexte d’un projet UX/UI Design',
                    'M105' => 'Veille graphique',
                    'M106' => 'Concepts de l’UX/UI Design',
                    'M107' => 'Logiciels de modélisation graphique',
                    'M108' => 'Création et utilisation d’interactions digitales',
                ]
            ],
            [
                'nom' => 'Infrastructure Digitale',
                'opt' => null,
                'niveau' => '1',
                'code' => 'ID1',
                'modules' => [
                    'EGTS101' => 'Arabe',
                    'EGTS102' => 'Français',
                    'EGTS103' => 'Anglais technique/Espagnole',
                    'EGTS104' => 'Culture entrepreneuriale-Partie 1',
                    'EGTS105' => 'Compétences comportementales et sociales',
                    'EGTS108' => 'Entrepreneuriat-PIE 1',
                    'EGTSA106' => 'Culture et techniques avancées du numérique',
                    'M101' => 'Se situer au regard du métier et de la démarche de formation',
                    'M102' => 'Comprendre les enjeux d’un système d’information',
                    'M103' => 'Concevoir un réseau informatique',
                    'M104' => 'Fonctionnement du système d’exploitation',
                    'M105' => 'Gérer une infrastructure virtualisée',
                    'M106' => 'Automatiser les tâches d’administration',
                    'M107' => 'Sécuriser un système d’information',
                    'M108' => 'Développer une veille technologique',
                ]
            ],
            [
                'nom' => 'Intelligence Artificielle',
                'opt' => null,
                'niveau' => '1',
                'code' => 'AI1',
                'modules' => [
                    'EGTS101' => 'Arabe',
                    'EGTS102' => 'Français',
                    'EGTS103' => 'Anglais technique',
                    'EGTS104' => 'Culture entrepreneuriale',
                    'EGTS105' => 'Compétences comportementales',
                    'EGTS108' => 'Entrepreneuriat-PIE 1',
                    'M101' => 'Se situer au regard du métier et de la démarche de formation',
                    'M102' => 'Appliquer les principes du calcul mathématiques à l’intelligence artificielle',
                    'M103' => 'S’initier à l’intelligence artificielle',
                    'M104' => 'Acquérir les bases de l’algorithmique',
                    'M105' => 'Programmer en Python',
                    'M106' => 'Manipuler des bases de données',
                    'M107' => 'Collecter et traiter les données',
                    'M108' => 'S’initier à la sécurité des systèmes d’information',
                ]
            ],
            [
                'nom' => 'Développement Digital',
                'opt' => 'Applications Mobiles',
                'niveau' => '2',
                'code' => 'DEVOAM',
                'modules' => [
                    'EGTS202' => 'Français',
                    'EGTS203' => 'Anglais technique',
                    'EGTS204' => 'Culture entrepreneuriale',
                    'EGTS205' => 'Compétences comportementales',
                    'EGTS208' => 'Entrepreneuriat-PIE 2',
                    'EGTSA206' => 'Culture et techniques avancées du numérique',
                    'M201' => 'Bases du développement Android',
                    'M202' => 'Programmation KOTLIN',
                    'M203' => 'Gestion de projet',
                    'M204' => 'Initiation aux composants et modèle d’une application Android',
                    'M205' => 'Développement des interfaces utilisateurs sous Android',
                    'M206' => 'Elaboration d’une application Android sécurisée',
                    'M207' => 'Développement des applications IOS',
                    'M208' => 'Développement multiplateforme',
                ]
            ],
            [
                'nom' => 'Développement Digital',
                'opt' => 'Web Full Stack',
                'niveau' => '2',
                'code' => 'DEVOWFS',
                'modules' => [
                    'EGTS202' => 'Français',
                    'EGTS203' => 'Anglais technique',
                    'EGTS204' => 'Culture entrepreneuriale',
                    'EGTS205' => 'Compétences comportementales',
                    'EGTS208' => 'Entrepreneuriat-PIE 2',
                    'EGTSA206' => 'Culture et techniques avancées du numérique',
                    'M201' => 'Préparation d’un projet web',
                    'M202' => 'Approche agile',
                    'M203' => 'Gestion des données',
                    'M204' => 'Développement front-end',
                    'M205' => 'Développement back-end',
                    'M206' => 'Création d’une application Cloud native',
                ]
            ],
            [
                'nom' => 'Digital Design',
                'opt' => 'UI Designer',
                'niveau' => '2',
                'code' => 'DESOUI',
                'modules' => []
            ],
            [
                'nom' => 'Digital Design',
                'opt' => 'UX Designer',
                'niveau' => '2',
                'code' => 'DESOUX',
                'modules' => []
            ],
            [
                'nom' => 'Infrastructure Digitale',
                'opt' => 'Cyber sécurité',
                'niveau' => '2',
                'code' => 'IDOCS',
                'modules' => [
                    'EGTS202' => 'Français',
                    'EGTS203' => 'Anglais technique',
                    'EGTS204' => 'Culture entrepreneuriale',
                    'EGTS205' => 'Compétences comportementales',
                    'EGTS208' => 'Entrepreneuriat-PIE 2',
                    'EGTSA206' => 'Culture et techniques avancées du numérique',
                    'M201' => 'S’initier aux fondamentaux de la cybersécurité',
                    'M202' => 'Appliquer les méthodologies des tests d’intrusions',
                    'M203' => 'Analyser les attaques et les incidents de cybersécurité',
                    'M204' => 'Assurer le durcissement de la sécurité des systèmes et réseaux informatiques',
                    'M205' => 'Appréhender les méthodes d’investigation numérique',
                ]
            ],
            [
                'nom' => 'Infrastructure Digitale',
                'opt' => 'Systèmes et Réseaux',
                'niveau' => '2',
                'code' => 'IDOSR',
                'modules' => [
                    'EGTS202' => 'Français',
                    'EGTS203' => 'Anglais technique',
                    'EGTS204' => 'Culture entrepreneuriale',
                    'EGTS205' => 'Compétences comportementales',
                    'EGTS208' => 'Entrepreneuriat-PIE 2',
                    'EGTSA206' => 'Culture et techniques avancées du numérique',
                    'M201' => 'Mise en place d’une infrastructure réseaux',
                    'M202' => 'Administration d’un environnement Windows',
                    'M203' => 'Adminstration d’un environement Cloud',
                    'M204' => 'Enjeux de la technologie SDN',
                    'M205' => 'Administration d’un environnement Linux',
                ]
            ],
            [
                'nom' => 'Intelligence Artificielle',
                'opt' => 'Assistant Data Analyst',
                'niveau' => '2',
                'code' => 'IAOADA',
                'modules' => []
            ],
            [
                'nom' => 'Intelligence Artificielle',
                'opt' => 'Developpeur Chatbots',
                'niveau' => '2',
                'code' => 'IAODC',
                'modules' => []
            ]
        ];

        foreach ($data as $f) {
            $filiere = Filiere::create([
                'nom' => $f['nom'],
                'code' => $f['code'],
                'niveau' => $f['niveau'],
                'option_name' => $f['opt']
            ]);

            foreach ($f['modules'] as $code => $nom) {
                Module::create([
                    'filiere_id' => $filiere->id,
                    'code' => $code,
                    'nom' => $nom
                ]);
            }
        }
    }
}
