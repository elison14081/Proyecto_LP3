<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CarritoController extends Controller
{
    public function index()
    {
        $carrito = session('carrito', []);
        $total = 0;

        foreach ($carrito as $item) {
            $total += $item['precio'] * $item['cantidad'];
        }

        return view('cliente.carrito', compact('carrito', 'total'));
    }

    public function agregar(Request $request)
    {
        $request->validate([
            'producto_id' => 'required|exists:productos,id',
            'cantidad' => 'required|integer|min:1|max:50',
        ]);

        $producto = Producto::findOrFail($request->producto_id);
        $carrito = session('carrito', []);
        $cantidadExistente = isset($carrito[$producto->id]) ? $carrito[$producto->id]['cantidad'] : 0;
        $nuevaCantidad = $cantidadExistente + (int) $request->cantidad;

        if ($producto->stock < $nuevaCantidad) {
            return back()->with('error', 'Stock insuficiente para ' . $producto->nombre . '. Disponible: ' . $producto->stock . ' unidades.');
        }

        $carrito[$producto->id] = [
            'producto_id' => $producto->id,
            'nombre' => $producto->nombre,
            'precio' => (float) $producto->precio,
            'cantidad' => $nuevaCantidad,
        ];

        session(['carrito' => $carrito]);

        return back()->with('success', $producto->nombre . ' agregado al carrito.');
    }

    public function actualizar($id, Request $request)
    {
        $request->validate([
            'cantidad' => 'required|integer|min:1|max:50',
        ]);

        $carrito = session('carrito', []);

        if (! isset($carrito[$id])) {
            return back()->with('error', 'El producto no se encuentra en el carrito.');
        }

        $producto = Producto::findOrFail($id);
        $cantidad = (int) $request->cantidad;

        if ($producto->stock < $cantidad) {
            return back()->with('error', 'Solo hay ' . $producto->stock . ' unidades disponibles de ' . $producto->nombre . '.');
        }

        $carrito[$id]['cantidad'] = $cantidad;
        session(['carrito' => $carrito]);

        return back()->with('success', 'Cantidad actualizada correctamente.');
    }

    public function eliminar($id)
    {
        $carrito = session('carrito', []);

        if (isset($carrito[$id])) {
            unset($carrito[$id]);
            session(['carrito' => $carrito]);
        }

        return back()->with('success', 'Producto retirado del carrito.');
    }

    public function vaciar()
    {
        session()->forget('carrito');

        return back()->with('success', 'El carrito ha sido vaciado.');
    }

    public function procesarCompra(Request $request)
    {
        $carrito = session('carrito', []);

        if (empty($carrito)) {
            return back()->with('error', 'El carrito esta vacio. Agregue productos antes de confirmar.');
        }

        $request->validate([
            'direccion' => 'required|string|min:5|max:255',
            'metodo_pago' => 'required|in:Efectivo contra entrega,Yape / Plin,Tarjeta de credito/debito',
            'notas' => 'nullable|string|max:255',
        ], [
            'direccion.required' => 'La direccion de envio es obligatoria.',
            'direccion.min' => 'La direccion debe tener al menos 5 caracteres.',
            'metodo_pago.required' => 'Debe seleccionar un metodo de pago.',
        ]);

        try {
            DB::transaction(function () use ($carrito, $request) {
                $siguienteId = (Pedido::max('id') ?? 0) + 1;

                foreach ($carrito as $item) {
                    $producto = Producto::lockForUpdate()->findOrFail($item['producto_id']);

                    if ($producto->stock < $item['cantidad']) {
                        throw new \RuntimeException('Stock insuficiente para ' . $producto->nombre . '. Disponible: ' . $producto->stock . '.');
                    }

                    $producto->decrement('stock', $item['cantidad']);

                    $codigo = 'PED-' . str_pad($siguienteId, 4, '0', STR_PAD_LEFT);
                    $siguienteId++;

                    Pedido::create([
                        'codigo' => $codigo,
                        'user_id' => Auth::id(),
                        'producto_id' => $producto->id,
                        'nombre_producto' => $producto->nombre,
                        'cantidad' => $item['cantidad'],
                        'precio_unitario' => $producto->precio,
                        'total' => $producto->precio * $item['cantidad'],
                        'direccion_envio' => $request->direccion,
                        'estado' => 'Pendiente',
                        'metodo_pago' => $request->metodo_pago,
                        'notas' => $request->notas,
                    ]);
                }
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }

        session()->forget('carrito');

        return redirect()->route('cliente.pedidos')->with('success', 'Compra confirmada. Sus pedidos han sido registrados correctamente.');
    }
}
