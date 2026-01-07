<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SanitaireSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Récupérer tous les bovins
        $bovins = DB::table('bovins')->pluck('id')->toArray();

        if (empty($bovins)) {
            $this->command->info('Aucun bovin trouvé. Veuillez exécuter BovinSeeder avant.');
            return;
        }

        $sanitaires = [];

        foreach ($bovins as $bovin_id) {
            // Chaque bovin peut avoir 1 à 3 contrôles sanitaires
            $nombre_controles = rand(1, 3);

            for ($i = 0; $i < $nombre_controles; $i++) {
                $sanitaires[] = [
                    'bovin_id' => $bovin_id,
                    'date' => now()->subDays(rand(1, 1000))->format('Y-m-d'),
                    'details' => 'Contrôle sanitaire type ' . rand(1, 5),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        DB::table('sanitaires')->insert($sanitaires);
    }
}
