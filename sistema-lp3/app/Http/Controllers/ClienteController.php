<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ClienteController extends Controller
{
    // Muestra el panel principal del comprador / cliente
    public function dashboard()
    {
        // Resumen estatico del cliente
        $resumen = [
            'pedidos_activos' => 2,
            'compras_realizadas' => 5,
            'artesanos_seguidos' => 4,
            'total_invertido' => 'S/. 620.00',
        ];

        return view('cliente.dashboard', compact('resumen'));
    }

    // Muestra la tabla de pedidos del comprador con datos estaticos
    public function pedidos()
    {
        // Arreglo estatico con historial de pedidos de ejemplo
        $pedidos = [
            [
                'codigo' => 'PED-2026-001',
                'producto' => 'Poncho Andino de Alpaca',
                'artesano' => 'Carlos Artesano',
                'cantidad' => 1,
                'total' => 'S/. 150.00',
                'fecha' => '2026-11-01',
                'estado' => 'Entregado',
            ],
            [
                'codigo' => 'PED-2026-002',
                'producto' => 'Torito de Pucara Esmaltado',
                'artesano' => 'Carlos Artesano',
                'cantidad' => 2,
                'total' => 'S/. 90.00',
                'fecha' => '2026-11-04',
                'estado' => 'En Camino',
            ],
            [
                'codigo' => 'PED-2026-003',
                'producto' => 'Retablo Ayacuchano Tradicional',
                'artesano' => 'Taller Ayacucho',
                'cantidad' => 1,
                'total' => 'S/. 220.00',
                'fecha' => '2026-11-07',
                'estado' => 'Pendiente',
            ],
            [
                'codigo' => 'PED-2026-004',
                'producto' => 'Manta Telar a Mano',
                'artesano' => 'Artesanias Huanuco',
                'cantidad' => 1,
                'total' => 'S/. 95.00',
                'fecha' => '2026-11-09',
                'estado' => 'Preparando envio',
            ],
        ];

        return view('cliente.pedidos', compact('pedidos'));
    }

    // Muestra el formulario para realizar un pedido artesanal personalizado
    public function createPedido()
    {
        return view('cliente.pedido-create');
    }

    // Procesa la validacion del formulario de pedido
    public function storePedido(Request $request)
    {
        // Validacion de campos requeridos
        $request->validate([
            'producto_seleccionado' => 'required',
            'cantidad' => 'required|integer|min:1',
            'direccion_entrega' => 'required|min:5',
            'ciudad' => 'required',
            'metodo_pago' => 'required',
            'instrucciones_especiales' => 'nullable|max:200',
        ]);

        // Simula guardado sin tocar base de datos
        return redirect()->route('cliente.pedido.create')->with('success', 'Pedido validado y registrado correctamente (simulacion).');
    }
}

