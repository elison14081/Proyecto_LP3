<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Muestra el panel principal del administrador
    public function dashboard()
    {
        // Datos estaticos de resumen para el dashboard
        $resumen = [
            'total_usuarios' => 48,
            'total_artesanos' => 18,
            'total_clientes' => 30,
            'tiendas_activas' => 15,
            'ventas_mes' => 'S/. 12,450.00',
        ];

        return view('admin.dashboard', compact('resumen'));
    }

    // Muestra la tabla de usuarios registrados con datos estaticos
    public function usuarios()
    {
        // Arreglo estatico con datos de ejemplo de usuarios
        $usuarios = [
            [
                'id' => 1,
                'nombre' => 'Administrador General',
                'email' => 'admin@artesanias.com',
                'rol' => 'Administrador',
                'fecha_registro' => '2026-10-15',
                'estado' => 'Activo',
            ],
            [
                'id' => 2,
                'nombre' => 'Carlos Artesano',
                'email' => 'artesano@artesanias.com',
                'rol' => 'Artesano',
                'fecha_registro' => '2026-10-18',
                'estado' => 'Activo',
            ],
            [
                'id' => 3,
                'nombre' => 'Ana Compradora',
                'email' => 'cliente@artesanias.com',
                'rol' => 'Cliente',
                'fecha_registro' => '2026-10-20',
                'estado' => 'Activo',
            ],
            [
                'id' => 4,
                'nombre' => 'Maria Quispe Perez',
                'email' => 'mquispe@gmail.com',
                'rol' => 'Artesano',
                'fecha_registro' => '2026-10-22',
                'estado' => 'Pendiente',
            ],
            [
                'id' => 5,
                'nombre' => 'Juan Rodriguez Soto',
                'email' => 'jrodriguez@hotmail.com',
                'rol' => 'Cliente',
                'fecha_registro' => '2026-10-25',
                'estado' => 'Inactivo',
            ],
        ];

        return view('admin.usuarios', compact('usuarios'));
    }

    // Muestra el formulario para crear una categoria artesanal
    public function createCategoria()
    {
        return view('admin.categoria-create');
    }

    // Procesa la validacion del formulario de categoria
    public function storeCategoria(Request $request)
    {
        // Validacion de campos requeridos
        $request->validate([
            'nombre_categoria' => 'required|min:3|max:60',
            'codigo' => 'required|max:10',
            'descripcion' => 'required|min:10',
            'estado' => 'required|in:activa,inactiva',
        ]);

        // Simula guardado sin tocar base de datos
        return redirect()->route('admin.categoria.create')->with('success', 'Categoria validada y registrada correctamente (simulacion).');
    }
}

