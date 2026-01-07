<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VaccinationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Récupérer tous les bovins existants
        $bovins = DB::table('bovins')->pluck('id')->toArray();

        if (empty($bovins)) {
            $this->command->info('Aucun bovin trouvé. Veuillez exécuter BovinSeeder avant.');
            return;
        }

        $vaccinations = [];

        foreach ($bovins as $bovin_id) {
            // Chaque bovin peut avoir 1 à 3 vaccinations
            $nombre_vaccinations = rand(1, 3);

            for ($i = 0; $i < $nombre_vaccinations; $i++) {
                $vaccinations[] = [
                    'bovin_id' => $bovin_id,
                    'date_vaccination' => now()->subDays(rand(1, 1000))->format('Y-m-d'),
                    'details' => 'Vaccination type ' . rand(1, 5),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        DB::table('vaccinations')->insert($vaccinations);
    }
}
