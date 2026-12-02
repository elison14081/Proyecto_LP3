<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function usuarios()
    {
        $usuarios = User::withCount('pedidos')->orderBy('id')->get();

        return view('admin.usuarios', compact('usuarios'));
    }

    public function productos()
    {
        $productos = Producto::orderBy('id', 'desc')->get();

        return view('admin.productos.index', compact('productos'));
    }

    public function crearProducto()
    {
        return view('admin.productos.crear');
    }

    public function guardarProducto(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|min:3|max:120',
            'categoria' => 'required|string|max:60',
            'origen' => 'required|string|max:60',
            'precio' => 'required|numeric|min:0.50|max:10000',
            'stock' => 'required|integer|min:0|max:5000',
            'descripcion' => 'nullable|string|max:500',
        ], [
            'nombre.required' => 'El nombre del producto es obligatorio.',
            'nombre.min' => 'El nombre debe tener al menos 3 caracteres.',
            'categoria.required' => 'La categoria es obligatoria.',
            'origen.required' => 'El origen es obligatorio.',
            'precio.required' => 'El precio es obligatorio.',
            'precio.numeric' => 'El precio debe ser un numero valido.',
            'precio.min' => 'El precio minimo es S/. 0.50.',
            'stock.required' => 'El stock es obligatorio.',
            'stock.integer' => 'El stock debe ser un numero entero.',
            'stock.min' => 'El stock no puede ser negativo.',
        ]);

        Producto::create($datos);

        return redirect()->route('admin.productos')->with('success', 'Producto registrado correctamente.');
    }

    public function editarProducto($id)
    {
        $producto = Producto::findOrFail($id);

        return view('admin.productos.editar', compact('producto'));
    }

    public function actualizarProducto($id, Request $request)
    {
        $producto = Producto::findOrFail($id);

        $datos = $request->validate([
            'nombre' => 'required|string|min:3|max:120',
            'categoria' => 'required|string|max:60',
            'origen' => 'required|string|max:60',
            'precio' => 'required|numeric|min:0.50|max:10000',
            'stock' => 'required|integer|min:0|max:5000',
            'descripcion' => 'nullable|string|max:500',
        ], [
            'nombre.required' => 'El nombre del producto es obligatorio.',
            'categoria.required' => 'La categoria es obligatoria.',
            'origen.required' => 'El origen es obligatorio.',
            'precio.required' => 'El precio es obligatorio.',
            'stock.required' => 'El stock es obligatorio.',
        ]);

        $producto->update($datos);

        return redirect()->route('admin.productos')->with('success', 'Producto actualizado correctamente.');
    }

    public function eliminarProducto($id)
    {
        $producto = Producto::findOrFail($id);
        $producto->delete();

        return redirect()->route('admin.productos')->with('success', 'Producto eliminado del catalogo.');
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
        $estadoAnterior = $pedido->estado;

        if ($estadoAnterior !== 'Cancelado' && $request->estado === 'Cancelado' && $pedido->producto_id) {
            $producto = Producto::find($pedido->producto_id);
            if ($producto) {
                $producto->increment('stock', $pedido->cantidad);
            }
        }

        $pedido->update(['estado' => $request->estado]);

        return back()->with('success', 'Estado del pedido ' . $pedido->codigo . ' actualizado a ' . $request->estado . '.');
    }

    public function reportes(Request $request)
    {
        $query = Pedido::with('user')->latest();

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        if ($request->filled('desde')) {
            $query->whereDate('created_at', '>=', $request->desde);
        }

        if ($request->filled('hasta')) {
            $query->whereDate('created_at', '<=', $request->hasta);
        }

        $pedidos = $query->get();

        $totalPedidos = $pedidos->count();
        $pedidosEntregados = $pedidos->where('estado', 'Entregado')->count();
        $pedidosPendientes = $pedidos->where('estado', 'Pendiente')->count();
        $ingresosTotales = $pedidos->where('estado', '!=', 'Cancelado')->sum('total');
        $productosStockBajo = Producto::where('stock', '<=', 10)->orderBy('stock')->get();

        return view('admin.reportes', compact(
            'pedidos',
            'totalPedidos',
            'pedidosEntregados',
            'pedidosPendientes',
            'ingresosTotales',
            'productosStockBajo'
        ));
    }

    public function exportarCsv(Request $request)
    {
        $query = Pedido::with('user')->latest();

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        if ($request->filled('desde')) {
            $query->whereDate('created_at', '>=', $request->desde);
        }

        if ($request->filled('hasta')) {
            $query->whereDate('created_at', '<=', $request->hasta);
        }

        $pedidos = $query->get();

        return response()->streamDownload(function () use ($pedidos) {
            $salida = fopen('php://output', 'w');
            fputcsv($salida, ['Codigo', 'Cliente', 'Producto', 'Cantidad', 'Precio Unitario', 'Total', 'Metodo de Pago', 'Estado', 'Fecha']);

            foreach ($pedidos as $pedido) {
                fputcsv($salida, [
                    $pedido->codigo,
                    $pedido->user ? $pedido->user->name : 'Cliente',
                    $pedido->nombre_producto,
                    $pedido->cantidad,
                    $pedido->precio_unitario,
                    $pedido->total,
                    $pedido->metodo_pago,
                    $pedido->estado,
                    $pedido->created_at ? $pedido->created_at->format('Y-m-d H:i') : '',
                ]);
            }

            fclose($salida);
        }, 'reporte_pedidos.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
