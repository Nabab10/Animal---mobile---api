<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class BovinSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Vérifier qu'il y a des fermes
        $fermes = DB::table('fermes')->pluck('id')->toArray();

        if (empty($fermes)) {
            $this->command->info('Aucune ferme trouvée. Veuillez exécuter FermeSeeder avant.');
            return;
        }

        $bovins = [
            [
                'ferme_id' => $fermes[0],
                'parent_id' => null,
                'nom' => 'Bovin 1',
                'numero_identification' => Str::uuid(),
                'age' => 3,
                'race' => 'Holstein',
                'date_naissance' => now()->subYears(3)->format('Y-m-d'),
                'sexe' => 'Femelle',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'ferme_id' => $fermes[0],
                'parent_id' => null,
                'nom' => 'Bovin 2',
                'numero_identification' => Str::uuid(),
                'age' => 2,
                'race' => 'Charolaise',
                'date_naissance' => now()->subYears(2)->format('Y-m-d'),
                'sexe' => 'Mâle',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'ferme_id' => $fermes[1] ?? $fermes[0],
                'parent_id' => null,
                'nom' => 'Bovin 3',
                'numero_identification' => Str::uuid(),
                'age' => 1,
                'race' => 'Montbéliarde',
                'date_naissance' => now()->subYear()->format('Y-m-d'),
                'sexe' => 'Femelle',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('bovins')->insert($bovins);
    }
}
