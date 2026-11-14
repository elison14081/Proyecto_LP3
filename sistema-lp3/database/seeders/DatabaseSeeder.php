<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Datos iniciales para el sistema (Hito 1 y Hito 2)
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

        // Catalogo de productos artesanales
        $this->call(ProductoSeeder::class);

        // Pedidos de prueba del cliente
        $this->call(PedidoSeeder::class);
    }
}
