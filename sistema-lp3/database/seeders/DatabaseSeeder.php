<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Usuarios de prueba para el Hito 1
     */
    public function run(): void
    {
        // Usuario administrador
        User::create([
            'name' => 'Usuario Administrador',
            'email' => 'admin@udh.edu.pe',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // Usuario cliente
        User::create([
            'name' => 'Usuario Cliente',
            'email' => 'cliente@udh.edu.pe',
            'password' => Hash::make('password123'),
            'role' => 'cliente',
        ]);
    }
}
