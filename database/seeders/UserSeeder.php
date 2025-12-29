<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'nom' => 'Support',
                'prenom' => 'IT',
                'telephone' => '0100000001',
                'email' => 'supportit@delcomgroup-tech.com',
                'password' => 'password123',
                'role' => 'admin',
            ],

            // 6 fermiers
            [
                'nom' => 'Akpo',
                'prenom' => 'Jean',
                'telephone' => '0100000002',
                'email' => 'jean.fermier1@example.com',
                'password' => 'password123',
                'role' => 'fermier',
            ],
            [
                'nom' => 'Adjovi',
                'prenom' => 'Marie',
                'telephone' => '0100000003',
                'email' => 'marie.fermier2@example.com',
                'password' => 'password123',
                'role' => 'fermier',
            ],
            [
                'nom' => 'Toko',
                'prenom' => 'Paul',
                'telephone' => '0100000004',
                'email' => 'paul.fermier3@example.com',
                'password' => 'password123',
                'role' => 'fermier',
            ],
            [
                'nom' => 'Gnonlonfoun',
                'prenom' => 'Sophie',
                'telephone' => '0100000005',
                'email' => 'sophie.fermier4@example.com',
                'password' => 'password123',
                'role' => 'fermier',
            ],
            [
                'nom' => 'Zinsou',
                'prenom' => 'Pierre',
                'telephone' => '0100000006',
                'email' => 'pierre.fermier5@example.com',
                'password' => 'password123',
                'role' => 'fermier',
            ],
            [
                'nom' => 'Kouassi',
                'prenom' => 'Jean',
                'telephone' => '0100000007',
                'email' => 'jean.fermier6@example.com',
                'password' => 'password123',
                'role' => 'fermier',
            ],
            // 2 techniciens
            [
                'nom' => 'Mensah',
                'prenom' => 'Adele',
                'telephone' => '0100000008',
                'email' => 'adele.tech1@example.com',
                'password' => 'password123',
                'role' => 'technicien',
            ],
            [
                'nom' => 'Loko',
                'prenom' => 'Brice',
                'telephone' => '0100000009',
                'email' => 'brice.tech2@example.com',
                'password' => 'password123',
                'role' => 'technicien',
            ],
            // 1 chercheur
            [
                'nom' => 'Amoussa',
                'prenom' => 'Leila',
                'telephone' => '0100000010',
                'email' => 'leila.chercheur@example.com',
                'password' => 'password123',
                'role' => 'chercheur',
            ],
            // 1 chercheur
            [
                'nom' => 'DAGNIHO',
                'prenom' => 'Maëlle',
                'telephone' => '0100000010',
                'email' => 'maelledagniho@gmail.com',
                'password' => 'password123',
                'role' => 'admin',
            ],
            [
                'nom' => 'Gille',
                'prenom' => 'ZINZOU',
                'telephone' => '0700000011',
                'email' => 'stagiaires@delcomgroup-tech.com',
                'password' => 'password123',
                'role' => 'fermier',
            ]
        ];

        foreach ($users as $userData) {
            $user = User::create([
                'nom' => $userData['nom'],
                'prenom' => $userData['prenom'],
                'telephone' => $userData['telephone'],
                'email' => $userData['email'],
                'password' => Hash::make($userData['password']),
            ]);
            $user->assignRole($userData['role']);
        }
    }
}
