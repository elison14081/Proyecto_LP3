<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ArtesanoController extends Controller
{
    // Muestra el panel principal del artesano
    public function dashboard()
    {
        // Metricas estaticas de ejemplo
        $metricas = [
            'productos_publicados' => 6,
            'pedidos_pendientes' => 3,
            'ventas_completadas' => 14,
            'ingresos_mes' => 'S/. 1,820.00',
            'calificacion_promedio' => '4.8 / 5.0',
        ];

        return view('artesano.dashboard', compact('metricas'));
    }

    // Muestra la tabla de productos del artesano con datos estaticos
    public function productos()
    {
        // Arreglo estatico con datos de ejemplo de productos
        $productos = [
            [
                'id' => 101,
                'nombre' => 'Poncho Andino de Alpaca',
                'categoria' => 'Textileria',
                'region' => 'Cusco',
                'precio' => 'S/. 150.00',
                'stock' => 12,
                'estado' => 'Disponible',
            ],
            [
                'id' => 102,
                'nombre' => 'Torito de Pucara Esmaltado',
                'categoria' => 'Ceramica',
                'region' => 'Puno',
                'precio' => 'S/. 45.00',
                'stock' => 25,
                'estado' => 'Disponible',
            ],
            [
                'id' => 103,
                'nombre' => 'Retablo Ayacuchano Tradicional',
                'categoria' => 'Escultura',
                'region' => 'Ayacucho',
                'precio' => 'S/. 220.00',
                'stock' => 5,
                'estado' => 'Bajo Stock',
            ],
            [
                'id' => 104,
                'nombre' => 'Manta Telar a Mano',
                'categoria' => 'Textileria',
                'region' => 'Huanuco',
                'precio' => 'S/. 95.00',
                'stock' => 8,
                'estado' => 'Disponible',
            ],
            [
                'id' => 105,
                'nombre' => 'Jarra de Barro Cocido',
                'categoria' => 'Alfareria',
                'region' => 'Huanuco',
                'precio' => 'S/. 35.00',
                'stock' => 0,
                'estado' => 'Agotado',
            ],
        ];

        return view('artesano.productos', compact('productos'));
    }

    // Muestra el formulario para registrar un nuevo producto
    public function createProducto()
    {
        return view('artesano.producto-create');
    }

    // Procesa la validacion del formulario de producto
    public function storeProducto(Request $request)
    {
        // Validacion de campos requeridos
        $request->validate([
            'nombre' => 'required|min:4|max:100',
            'categoria' => 'required',
            'region' => 'required',
            'precio' => 'required|numeric|min:1',
            'stock' => 'required|integer|min:0',
            'descripcion' => 'required|min:10',
        ]);

        // Simula guardado sin tocar base de datos
        return redirect()->route('artesano.producto.create')->with('success', 'Producto validado y registrado correctamente (simulacion).');
    }
}

