<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Usuario Administrador',
            'email' => 'admin@udh.edu.pe',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Usuario Cliente',
            'email' => 'cliente@udh.edu.pe',
            'password' => Hash::make('password123'),
            'role' => 'cliente',
        ]);

        $this->call(ProductoSeeder::class);
        $this->call(PedidoSeeder::class);
    }
}
