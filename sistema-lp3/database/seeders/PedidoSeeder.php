<?php

namespace Database\Seeders;

use App\Models\Pedido;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Database\Seeder;

class PedidoSeeder extends Seeder
{
    public function run(): void
    {
        $cliente = User::where('role', 'cliente')->first();

        if (! $cliente) {
            return;
        }

        $prod1 = Producto::where('nombre', 'Poncho de Lana de Alpaca')->first();
        $prod2 = Producto::where('nombre', 'Torito de Pucara en Ceramica')->first();
        $prod3 = Producto::where('nombre', 'Manta Etnica Bordada a Mano')->first();

        $pedidos = [
            [
                'codigo' => 'PED-0001',
                'user_id' => $cliente->id,
                'producto_id' => $prod1 ? $prod1->id : null,
                'nombre_producto' => 'Poncho de Lana de Alpaca',
                'cantidad' => 1,
                'precio_unitario' => 130.00,
                'total' => 130.00,
                'direccion_envio' => 'Jr. Dos de Mayo 650, Huanuco',
                'estado' => 'Entregado',
                'metodo_pago' => 'Yape / Plin',
                'notas' => 'Color natural gris con detalles en marron.',
                'created_at' => now()->subDays(3),
            ],
            [
                'codigo' => 'PED-0002',
                'user_id' => $cliente->id,
                'producto_id' => $prod2 ? $prod2->id : null,
                'nombre_producto' => 'Torito de Pucara en Ceramica',
                'cantidad' => 2,
                'precio_unitario' => 45.00,
                'total' => 90.00,
                'direccion_envio' => 'Jr. Ayacucho 120, Huanuco',
                'estado' => 'Pendiente',
                'metodo_pago' => 'Efectivo contra entrega',
                'notas' => 'Para envio como obsequio con embalaje cuidadoso.',
                'created_at' => now()->subDays(1),
            ],
            [
                'codigo' => 'PED-0003',
                'user_id' => $cliente->id,
                'producto_id' => $prod3 ? $prod3->id : null,
                'nombre_producto' => 'Manta Etnica Bordada a Mano',
                'cantidad' => 1,
                'precio_unitario' => 85.00,
                'total' => 85.00,
                'direccion_envio' => 'Av. Alameda de la Republica 310, Huanuco',
                'estado' => 'En camino',
                'metodo_pago' => 'Tarjeta de credito/debito',
                'notas' => 'Entregar en horario de oficina.',
                'created_at' => now(),
            ],
        ];

        foreach ($pedidos as $p) {
            Pedido::create($p);
        }
    }
}

