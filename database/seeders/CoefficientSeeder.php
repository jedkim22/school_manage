<?php

namespace Database\Seeders;

use App\Models\Classe;
use App\Models\Coefficient;
use App\Models\Matiere;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CoefficientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $classes = Classe::all();
        $matieres = Matiere::all();

        if ($classes->isEmpty() || $matieres->isEmpty()) {
            $this->command->warn('No classes or matieres found. Run ClasseSeeder and MatiereSeeder first.');
            return;
        }

        $coefficients = [];

        foreach ($classes as $classe) {
            foreach ($matieres as $matiere) {
                $coefficients[] = [
                    'id_classe' => $classe->id,
                    'id_matiere' => $matiere->id,
                    'coef' => rand(1, 5), // Random coefficient between 1 and 5
                ];
            }
        }

        foreach ($coefficients as $coeff) {
            Coefficient::firstOrCreate(
                ['id_classe' => $coeff['id_classe'], 'id_matiere' => $coeff['id_matiere']],
                $coeff
            );
        }
    }
}
