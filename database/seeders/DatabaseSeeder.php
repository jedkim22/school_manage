<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        $this->call([
            UserRoleSeeder::class,
            ClasseSeeder::class,
            MatiereSeeder::class,
            EtudiantSeeder::class,
            CoefficientSeeder::class,
            ExamenSeeder::class,
        ]);
    }
}
