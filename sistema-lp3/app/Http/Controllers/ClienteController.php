<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ClienteController extends Controller
{
    // Muestra la tabla de pedidos con datos de ejemplo estaticos
    public function pedidos()
    {
        // Arreglo estatico con datos de prueba
        $pedidos = [
            ['codigo' => 'PED-001', 'producto' => 'Poncho de Lana', 'cantidad' => 1, 'precio' => 'S/. 120.00', 'estado' => 'Entregado'],
            ['codigo' => 'PED-002', 'producto' => 'Torito de Ceramica', 'cantidad' => 2, 'precio' => 'S/. 50.00', 'estado' => 'Pendiente'],
            ['codigo' => 'PED-003', 'producto' => 'Manta Artesanal', 'cantidad' => 1, 'precio' => 'S/. 85.00', 'estado' => 'Enviado'],
        ];

        return view('cliente.pedidos', compact('pedidos'));
    }

    // Muestra el formulario para solicitar un pedido
    public function create()
    {
        return view('cliente.formulario');
    }

    // Procesa la validacion del formulario
    public function store(Request $request)
    {
        $request->validate([
            'producto' => 'required',
            'cantidad' => 'required|numeric|min:1',
            'direccion' => 'required',
        ]);

        return back()->with('success', 'Pedido enviado y validado correctamente.');
    }
}
