<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // Créer une matière si elle n'existe pas
        $matiere = \App\Models\Matiere::firstOrCreate(['nom' => 'Mathématiques']);

        User::updateOrCreate(
            ['email' => 'enseignant@example.com'],
            [
                'name' => 'Enseignant User',
                'password' => Hash::make('password'),
                'role' => 'enseignant',
                'matiere_id' => $matiere->id,
            ]
        );
    }
}
