<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class FermeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Exemple de plusieurs fermes
        $fermes = [
            [
                'user_id' => 1,
                'numero_identification' => Str::uuid(),
                'nom' => 'Ferme du Soleil',
                'commune' => 'Commune A',
                'ville' => 'Ville A',
                'departement' => 'Departement A',
                'latitude' => 48.8566,
                'longitude' => 2.3522,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 2,
                'numero_identification' => Str::uuid(),
                'nom' => 'Ferme des Champs',
                'commune' => 'Commune B',
                'ville' => 'Ville B',
                'departement' => 'Departement B',
                'latitude' => 43.6045,
                'longitude' => 1.444,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Insérer dans la table
        DB::table('fermes')->insert($fermes);
    }
}
