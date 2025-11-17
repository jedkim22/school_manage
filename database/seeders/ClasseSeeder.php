<?php

namespace Database\Seeders;

use App\Models\Classe;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ClasseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $classes = [
            ['nom' => 'Classe 1'],
            ['nom' => 'Classe 2'],
            ['nom' => 'Classe 3'],
        ];

        foreach ($classes as $classe) {
            Classe::firstOrCreate($classe);
        }
    }
}
