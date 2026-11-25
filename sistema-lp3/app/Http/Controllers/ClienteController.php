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

    public function create()
    {
        $productos = Producto::orderBy('nombre')->get();

        return view('cliente.formulario', compact('productos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'producto_id' => 'nullable|exists:productos,id',
            'producto' => 'nullable|string|max:100',
            'cantidad' => 'required|integer|min:1|max:50',
            'direccion' => 'required|string|min:5|max:255',
            'metodo_pago' => 'required|in:Efectivo contra entrega,Yape / Plin,Tarjeta de credito/debito',
            'notas' => 'nullable|string|max:255',
        ], [
            'cantidad.required' => 'La cantidad es obligatoria.',
            'cantidad.integer' => 'La cantidad debe ser un numero entero.',
            'cantidad.min' => 'La cantidad minima es 1 unidad.',
            'direccion.required' => 'La direccion de envio es obligatoria.',
            'direccion.min' => 'La direccion debe tener al menos 5 caracteres.',
            'metodo_pago.required' => 'El metodo de pago es obligatorio.',
        ]);

        $nombreProducto = 'Artesania tradicional';
        $precioUnitario = 45.00;
        $productoId = null;
        $cantidad = (int) $request->cantidad;

        if ($request->filled('producto_id')) {
            $producto = Producto::find($request->producto_id);
            if ($producto) {
                if ($producto->stock < $cantidad) {
                    return back()->withErrors([
                        'cantidad' => 'Stock insuficiente para ' . $producto->nombre . '. Disponible: ' . $producto->stock . ' unidades.',
                    ])->withInput();
                }
                $nombreProducto = $producto->nombre;
                $precioUnitario = $producto->precio;
                $productoId = $producto->id;
            }
        } elseif ($request->filled('producto')) {
            $nombreProducto = trim($request->producto);
        } else {
            return back()->withErrors(['producto' => 'Debe seleccionar o escribir un producto artesanal.'])->withInput();
        }

        $total = $precioUnitario * $cantidad;

        $codigo = DB::transaction(function () use ($productoId, $nombreProducto, $cantidad, $precioUnitario, $total, $request) {
            if ($productoId) {
                Producto::where('id', $productoId)->decrement('stock', $cantidad);
            }

            $siguienteId = (Pedido::max('id') ?? 0) + 1;
            $codigoGenerado = 'PED-' . str_pad($siguienteId, 4, '0', STR_PAD_LEFT);

            Pedido::create([
                'codigo' => $codigoGenerado,
                'user_id' => Auth::id(),
                'producto_id' => $productoId,
                'nombre_producto' => $nombreProducto,
                'cantidad' => $cantidad,
                'precio_unitario' => $precioUnitario,
                'total' => $total,
                'direccion_envio' => $request->direccion,
                'estado' => 'Pendiente',
                'metodo_pago' => $request->metodo_pago,
                'notas' => $request->notas,
            ]);

            return $codigoGenerado;
        });

        return redirect()->route('cliente.pedidos')->with('success', 'Pedido ' . $codigo . ' registrado correctamente.');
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
