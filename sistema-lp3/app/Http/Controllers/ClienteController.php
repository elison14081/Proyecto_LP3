<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ClienteController extends Controller
{
    public function pedidos()
    {
        $pedidos = Pedido::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('cliente.pedidos', compact('pedidos'));
    }

    public function productos(Request $request)
    {
        $query = Producto::query();

        if ($request->filled('categoria')) {
            $query->where('categoria', $request->categoria);
        }

        if ($request->filled('buscar')) {
            $query->where(function ($q) use ($request) {
                $q->where('nombre', 'like', '%' . $request->buscar . '%')
                  ->orWhere('origen', 'like', '%' . $request->buscar . '%');
            });
        }

        $productos = $query->orderBy('nombre')->get();
        $categorias = Producto::select('categoria')->distinct()->pluck('categoria');

        return view('cliente.productos', compact('productos', 'categorias'));
    }

    public function show($id)
    {
        $pedido = Pedido::where('user_id', Auth::id())->findOrFail($id);

        return view('cliente.detalle', compact('pedido'));
    }

    public function comprobante($id)
    {
        $pedido = Pedido::with('user')->where('user_id', Auth::id())->findOrFail($id);

        return view('cliente.comprobante', compact('pedido'));
    }

    public function cancelar($id)
    {
        $pedido = Pedido::where('user_id', Auth::id())
            ->where('estado', 'Pendiente')
            ->findOrFail($id);

        DB::transaction(function () use ($pedido) {
            if ($pedido->producto_id) {
                $producto = Producto::find($pedido->producto_id);
                if ($producto) {
                    $producto->increment('stock', $pedido->cantidad);
                }
            }

            $pedido->update(['estado' => 'Cancelado']);
        });

        return redirect()->route('cliente.pedidos')->with('success', 'El pedido ' . $pedido->codigo . ' ha sido cancelado.');
    }
}
