<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'nom' => 'Support',
            'prenom' => 'IT',
            'telephone' => '0190775682',
            'email' => 'nortonfrejus77@gmail.com',
            'password' => Hash::make('password123'),
        ]);
    }
}
