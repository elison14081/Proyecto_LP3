<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Muestra la tabla de usuarios con datos de ejemplo estaticos
    public function usuarios()
    {
        // Arreglo estatico con datos de prueba
        $usuarios = [
            ['id' => 1, 'nombre' => 'Administrador', 'email' => 'admin@udh.edu.pe', 'rol' => 'admin', 'estado' => 'Activo'],
            ['id' => 2, 'nombre' => 'Carlos Perez', 'email' => 'carlos@udh.edu.pe', 'rol' => 'cliente', 'estado' => 'Activo'],
            ['id' => 3, 'nombre' => 'Maria Lopez', 'email' => 'maria@udh.edu.pe', 'rol' => 'cliente', 'estado' => 'Inactivo'],
            ['id' => 4, 'nombre' => 'Juan Torres', 'email' => 'juan@udh.edu.pe', 'rol' => 'cliente', 'estado' => 'Activo'],
        ];

        return view('admin.usuarios', compact('usuarios'));
    }

    // Muestra el formulario para registrar una categoria
    public function create()
    {
        return view('admin.formulario');
    }

    // Procesa la validacion del formulario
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
