<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function usuarios()
    {
        $usuarios = [
            ['id' => 1, 'nombre' => 'Administrador', 'email' => 'admin@udh.edu.pe', 'rol' => 'admin', 'estado' => 'Activo'],
            ['id' => 2, 'nombre' => 'Carlos Perez', 'email' => 'carlos@udh.edu.pe', 'rol' => 'cliente', 'estado' => 'Activo'],
            ['id' => 3, 'nombre' => 'Maria Lopez', 'email' => 'maria@udh.edu.pe', 'rol' => 'cliente', 'estado' => 'Inactivo'],
            ['id' => 4, 'nombre' => 'Juan Torres', 'email' => 'juan@udh.edu.pe', 'rol' => 'cliente', 'estado' => 'Activo'],
        ];

        return view('admin.usuarios', compact('usuarios'));
    }

    public function pedidos()
    {
        $pedidos = Pedido::with('user')->latest()->get();

        return view('admin.pedidos', compact('pedidos'));
    }

    public function actualizarEstado($id, Request $request)
    {
        $request->validate([
            'estado' => 'required|in:Pendiente,En camino,Entregado,Cancelado',
        ]);

        $pedido = Pedido::findOrFail($id);
        $pedido->update(['estado' => $request->estado]);

        return back()->with('success', 'Estado del pedido ' . $pedido->codigo . ' actualizado a ' . $request->estado . '.');
    }

    public function create()
    {
        return view('admin.formulario');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|min:3',
            'codigo' => 'required',
            'descripcion' => 'required',
        ]);

        return back()->with('success', 'Formulario enviado y validado correctamente.');
    }
}
