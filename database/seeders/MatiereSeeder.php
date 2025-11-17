<?php

namespace Database\Seeders;

use App\Models\Matiere;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MatiereSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $matieres = [
            ['nom' => 'Mathématiques'],
            ['nom' => 'Français'],
            ['nom' => 'Histoire-Géographie'],
            ['nom' => 'Sciences Physiques'],
            ['nom' => 'Anglais'],
            ['nom' => 'Philosophie'],
        ];

        foreach ($matieres as $matiere) {
            Matiere::firstOrCreate($matiere);
        }
    }
}
