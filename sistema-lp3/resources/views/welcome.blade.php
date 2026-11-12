<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Marketplace de Productos Artesanales</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased min-h-screen flex flex-col justify-between" style="background-color: var(--color-background); color: var(--color-text);">

    <!-- Barra de navegacion superior -->
    <header class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <span class="font-bold text-lg" style="color: var(--color-primary);">Marketplace Artesanal</span>
                <span class="text-xs px-2 py-0.5 rounded text-white" style="background-color: var(--color-secondary);">Hito 1</span>
            </div>
            <nav class="flex items-center space-x-4 text-sm font-medium">
                @auth
                    <a href="{{ route('dashboard') }}" class="px-3 py-2 rounded text-white" style="background-color: var(--color-primary);">
                        Ir al Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="text-gray-700 hover:text-gray-900">
                        Iniciar Sesion
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="px-3 py-2 rounded text-white" style="background-color: var(--color-accent);">
                            Registrarse
                        </a>
                    @endif
                @endauth
            </nav>
        </div>
    </header>

    <!-- Contenido principal de bienvenida -->
    <main class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Banner principal -->
            <div class="bg-white p-8 rounded-lg border border-gray-200 shadow-sm text-center mb-10">
                <h1 class="text-3xl font-bold mb-4" style="color: var(--color-primary);">
                    Plataforma de Comercio de Artesanias Locales
                </h1>
                <p class="text-base text-gray-600 max-w-2xl mx-auto mb-6">
                    Espacio digital orientado a promover la identidad cultural y facilitar la conexion directa entre artesanos productores y compradores interesados en productos hechos a mano.
                </p>
                <div class="flex justify-center space-x-4">
                    @auth
                        <a href="{{ route('dashboard') }}" class="px-5 py-2.5 rounded font-medium text-white" style="background-color: var(--color-primary);">
                            Ingresar a mi cuenta ({{ ucfirst(Auth::user()->role) }})
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="px-5 py-2.5 rounded font-medium text-white" style="background-color: var(--color-primary);">
                            Acceder al Sistema
                        </a>
                        <a href="{{ route('register') }}" class="px-5 py-2.5 rounded font-medium text-white border border-gray-300" style="background-color: var(--color-accent);">
                            Crear una Cuenta
                        </a>
                    @endauth
                </div>
            </div>

            <!-- Modulos segun tipo de usuario -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
                <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-sm">
                    <h2 class="text-lg font-bold mb-2" style="color: var(--color-primary);">Modulo Administrador</h2>
                    <p class="text-sm text-gray-600 mb-4">
                        Supervision general de usuarios, aprobacion de tiendas artesanales y gestion de categorias del marketplace.
                    </p>
                    <ul class="text-xs text-gray-500 list-disc list-inside space-y-1">
                        <li>Control de cuentas de artesanos y clientes</li>
                        <li>Registro de categorias artesanales</li>
                        <li>Monitoreo de actividad global</li>
                    </ul>
                </div>

                <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-sm">
                    <h2 class="text-lg font-bold mb-2" style="color: var(--color-primary);">Modulo Artesano</h2>
                    <p class="text-sm text-gray-600 mb-4">
                        Gestion de catalogo de productos propios, control de existencias e informacion de su taller o tienda regional.
                    </p>
                    <ul class="text-xs text-gray-500 list-disc list-inside space-y-1">
                        <li>Publicacion de nuevos productos</li>
                        <li>Tabla de inventario y precios</li>
                        <li>Seguimiento de pedidos recibidos</li>
                    </ul>
                </div>

                <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-sm">
                    <h2 class="text-lg font-bold mb-2" style="color: var(--color-primary);">Modulo Comprador</h2>
                    <p class="text-sm text-gray-600 mb-4">
                        Exploracion de productos artesanales, registro de pedidos personalizados y seguimiento de envios.
                    </p>
                    <ul class="text-xs text-gray-500 list-disc list-inside space-y-1">
                        <li>Catalogo por region y rubro</li>
                        <li>Formulario de orden y envio</li>
                        <li>Historial de compras realizadas</li>
                    </ul>
                </div>
            </div>

            <!-- Informacion de Credenciales de Prueba para el Docente -->
            <div class="bg-white p-6 rounded-lg border border-gray-200">
                <h3 class="text-sm font-bold uppercase tracking-wider text-gray-500 mb-3">
                    Credenciales de prueba disponibles (Hito 1)
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                    <div class="p-3 bg-gray-50 rounded border border-gray-200">
                        <span class="font-bold block text-gray-800">Administrador:</span>
                        <span class="block text-gray-600">admin@artesanias.com</span>
                        <span class="block text-gray-500">Clave: admin12345</span>
                    </div>
                    <div class="p-3 bg-gray-50 rounded border border-gray-200">
                        <span class="font-bold block text-gray-800">Artesano:</span>
                        <span class="block text-gray-600">artesano@artesanias.com</span>
                        <span class="block text-gray-500">Clave: artesano123</span>
                    </div>
                    <div class="p-3 bg-gray-50 rounded border border-gray-200">
                        <span class="font-bold block text-gray-800">Cliente / Comprador:</span>
                        <span class="block text-gray-600">cliente@artesanias.com</span>
                        <span class="block text-gray-500">Clave: cliente123</span>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <!-- Pie de pagina -->
    <footer class="bg-white border-t border-gray-200 py-4 text-center text-xs text-gray-500">
        <p>Marketplace de Productos Artesanales - Curso: Lenguaje de Programacion III - Docente: Mg. Omar Sulca Correa - UDH 2026</p>
    </footer>

</body>
</html>
