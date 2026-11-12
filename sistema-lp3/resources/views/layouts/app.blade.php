<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Marketplace Artesanal') }}</title>

        <!-- Scripts y estilos -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased min-h-screen flex flex-col justify-between" style="background-color: var(--color-background); color: var(--color-text);">
        <div>
            @include('layouts.navigation')

            <!-- Encabezado de seccion -->
            @isset($header)
                <header class="bg-white border-b border-gray-200 shadow-sm">
                    <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Mensajes Flash de exito si existen -->
            @if (session('success'))
                <div class="max-w-7xl mx-auto mt-4 px-4 sm:px-6 lg:px-8">
                    <div class="p-4 rounded-md text-sm text-green-800 bg-green-100 border border-green-300">
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            <!-- Contenido principal -->
            <main class="py-6">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    {{ $slot }}
                </div>
            </main>
        </div>

        <!-- Pie de pagina comun -->
        <footer class="bg-white border-t border-gray-200 mt-12 py-4 text-center text-xs text-gray-500">
            <p>Marketplace de Productos Artesanales - Lenguaje de Programacion III - UDH 2026</p>
            <p class="mt-1">Sistema base para gestion de artesanos, clientes y administracion.</p>
        </footer>
    </body>
</html>
