<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Semilla de base de datos con usuarios de prueba para cada rol
     */
    public function run(): void
    {
        // Usuario Administrador de prueba
        User::create([
            'name' => 'Administrador General',
            'email' => 'admin@artesanias.com',
            'password' => Hash::make('admin12345'),
            'role' => 'admin',
        ]);

        // Usuario Artesano de prueba
        User::create([
            'name' => 'Carlos Artesano',
            'email' => 'artesano@artesanias.com',
            'password' => Hash::make('artesano123'),
            'role' => 'artesano',
        ]);

        // Usuario Cliente de prueba
        User::create([
            'name' => 'Ana Compradora',
            'email' => 'cliente@artesanias.com',
            'password' => Hash::make('cliente123'),
            'role' => 'cliente',
        ]);
    }
}
