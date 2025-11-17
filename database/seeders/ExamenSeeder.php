<?php

namespace Database\Seeders;

use App\Models\Classe;
use App\Models\Etudiant;
use App\Models\Examen;
use App\Models\Matiere;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ExamenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $classes = Classe::all();
        $matieres = Matiere::all();
        $etudiants = Etudiant::all();

        if ($classes->isEmpty() || $matieres->isEmpty() || $etudiants->isEmpty()) {
            $this->command->warn('No classes, matieres, or etudiants found. Run other seeders first.');
            return;
        }

        $trimestres = ['Trimestre I', 'Trimestre II', 'Trimestre III'];

        foreach ($etudiants as $etudiant) {
            foreach ($matieres as $matiere) {
                foreach ($trimestres as $trimestre) {
                    if (rand(1, 10) <= 7) {
                        Examen::firstOrCreate(
                            [
                                'id_etudiant' => $etudiant->id,
                                'id_matiere' => $matiere->id,
                                'trimestre' => $trimestre,
                            ],
                            [
                                'id_etudiant' => $etudiant->id,
                                'id_matiere' => $matiere->id,
                                'trimestre' => $trimestre,
                                'note' => rand(0, 20), // Random note between 0 and 20
                            ]
                        );
                    }
                }
            }
        }
    }
}
