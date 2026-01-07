<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TraitementSeeder extends Seeder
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

        $traitements = [];

        foreach ($bovins as $bovin_id) {
            // Chaque bovin peut avoir 1 à 3 traitements
            $nombre_traitements = rand(1, 3);

            for ($i = 0; $i < $nombre_traitements; $i++) {
                $traitements[] = [
                    'bovin_id' => $bovin_id,
                    'date_traitement' => now()->subDays(rand(1, 1000))->format('Y-m-d'),
                    'details' => 'Traitement type ' . rand(1, 5),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        DB::table('traitements')->insert($traitements);
    }
}
