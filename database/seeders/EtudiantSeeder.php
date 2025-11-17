<?php

namespace Database\Seeders;

use App\Models\Classe;
use App\Models\Etudiant;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EtudiantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $classes = Classe::all();

        if ($classes->isEmpty()) {
            $this->command->warn('No classes found. Run ClasseSeeder first.');
            return;
        }

        $etudiants = [
            [
                'matricule' => 'ETU001',
                'nom' => 'Rasoa',
                'prenom' => 'Kanto',
                'date_de_naissance' => '2005-01-15',
                'adresse' => 'Ambalavao',
                'id_classe' => $classes->first()->id,
            ],
            [
                'matricule' => 'ETU002',
                'nom' => 'Martin',
                'prenom' => 'Rakoto',
                'date_de_naissance' => '2004-03-22',
                'adresse' => 'Isotry',
                'id_classe' => $classes->first()->id,
            ],
            [
                'matricule' => 'ETU003',
                'nom' => 'Randria',
                'prenom' => 'Pierre',
                'date_de_naissance' => '2005-07-10',
                'adresse' => 'Andraharo',
                'id_classe' => $classes->skip(1)->first()->id ?? $classes->first()->id,
            ],
        ];

        foreach ($etudiants as $etudiant) {
            Etudiant::firstOrCreate(['matricule' => $etudiant['matricule']], $etudiant);
        }
    }
}
