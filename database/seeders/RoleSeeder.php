<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Créer les rôles de l'application
     */
    public function run(): void
    {
        // Créer le rôle Technicien
        Role::firstOrCreate(
            ['name' => 'technicien'],
            ['guard_name' => 'api']
        );

        // Créer le rôle Fermier
        Role::firstOrCreate(
            ['name' => 'fermier'],
            ['guard_name' => 'api']
        );
         // Créer le rôle Fermier
        Role::firstOrCreate(
            ['name' => 'chercheur'],
            ['guard_name' => 'api']
        );
          Role::firstOrCreate(
            ['name' => 'admin'],
            ['guard_name' => 'api']
        );


        $this->command->info('Rôles créés avec succès : technicien, fermier');
    }
}

