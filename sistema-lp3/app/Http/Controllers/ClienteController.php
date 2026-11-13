<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClienteController extends Controller
{
    // Muestra el listado de pedidos del cliente autenticado desde la base de datos
    public function pedidos()
    {
        // Se obtienen los registros guardados del usuario en sesion
        $pedidos = Pedido::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('cliente.pedidos', compact('pedidos'));
    }

    // Muestra el catalogo de productos artesanales disponibles
    public function productos()
    {
        $productos = Producto::orderBy('nombre')->get();

        return view('cliente.productos', compact('productos'));
    }

    // Muestra el formulario para registrar un nuevo pedido
    public function create()
    {
        $productos = Producto::orderBy('nombre')->get();

        return view('cliente.formulario', compact('productos'));
    }

    // Valida y guarda un nuevo pedido en la base de datos
    public function store(Request $request)
    {
        $request->validate([
            'producto_id' => 'nullable|exists:productos,id',
            'producto' => 'nullable|string|max:100',
            'cantidad' => 'required|integer|min:1|max:50',
            'direccion' => 'required|string|min:5|max:255',
            'notas' => 'nullable|string|max:255',
        ], [
            'cantidad.required' => 'La cantidad es obligatoria.',
            'cantidad.integer' => 'La cantidad debe ser un numero entero.',
            'cantidad.min' => 'La cantidad minima es 1 unidad.',
            'direccion.required' => 'La direccion de envio es obligatoria.',
            'direccion.min' => 'La direccion debe tener al menos 5 caracteres.',
        ]);

        // Determinar nombre y precio del producto
        $nombreProducto = 'Artesania tradicional';
        $precioUnitario = 45.00;
        $productoId = null;

        if ($request->filled('producto_id')) {
            $producto = Producto::find($request->producto_id);
            if ($producto) {
                $nombreProducto = $producto->nombre;
                $precioUnitario = $producto->precio;
                $productoId = $producto->id;
            }
        } elseif ($request->filled('producto')) {
            $nombreProducto = trim($request->producto);
        } else {
            return back()->withErrors(['producto' => 'Debe seleccionar o escribir un producto artesanal.'])->withInput();
        }

        $cantidad = (int) $request->cantidad;
        $total = $precioUnitario * $cantidad;

        // Generar codigo correlativo
        $correlativo = str_pad(Pedido::count() + 1, 4, '0', STR_PAD_LEFT);
        $codigo = 'PED-' . $correlativo;

        // Guardar en la base de datos mediante el modelo Pedido
        Pedido::create([
            'codigo' => $codigo,
            'user_id' => Auth::id(),
            'producto_id' => $productoId,
            'nombre_producto' => $nombreProducto,
            'cantidad' => $cantidad,
            'precio_unitario' => $precioUnitario,
            'total' => $total,
            'direccion_envio' => $request->direccion,
            'estado' => 'Pendiente',
            'notas' => $request->notas,
        ]);

        return redirect()->route('cliente.pedidos')->with('success', 'Pedido ' . $codigo . ' registrado correctamente.');
    }
}
