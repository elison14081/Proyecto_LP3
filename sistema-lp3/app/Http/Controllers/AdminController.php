<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function usuarios()
    {
        $usuarios = User::orderBy('id')->get();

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
