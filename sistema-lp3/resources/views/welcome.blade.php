<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bienvenida - Hito 1</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased min-h-screen flex flex-col justify-between" style="background-color: var(--color-background); color: var(--color-text);">

    <header class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <span class="font-bold text-base" style="color: var(--color-primary);">Marketplace Artesanal - Hito 1</span>
            <div class="flex items-center space-x-3 text-sm">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn-primary-custom text-sm">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-gray-700 hover:text-gray-900">Iniciar Sesion</a>
                    <a href="{{ route('register') }}" class="btn-accent-custom text-sm">Registrarse</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="py-10">
        <div class="max-w-4xl mx-auto px-4">
            <div class="bg-white p-6 rounded border border-gray-200 shadow-sm mb-6 text-center">
                <h1 class="text-2xl font-bold mb-2" style="color: var(--color-primary);">Bienvenido al Sistema de Artesanias</h1>
                <p class="text-sm text-gray-600 mb-4">
                    Este es el avance correspondiente al Hito 1 del curso Lenguaje de Programacion III.
                </p>
                <div class="flex justify-center space-x-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn-primary-custom text-sm">Ir al Dashboard ({{ Auth::user()->role }})</a>
                    @else
                        <a href="{{ route('login') }}" class="btn-primary-custom text-sm">Iniciar Sesion</a>
                        <a href="{{ route('register') }}" class="btn-secondary-custom text-sm">Crear Cuenta</a>
                    @endauth
                </div>
            </div>

            <div class="bg-white p-5 rounded border border-gray-200 shadow-sm">
                <h2 class="text-sm font-bold text-gray-700 mb-3 uppercase tracking-wider">Credenciales de prueba del sistema</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div class="p-3 bg-gray-50 rounded border border-gray-200">
                        <p class="font-bold text-gray-800">Usuario Administrador:</p>
                        <p class="text-gray-600">Correo: admin@udh.edu.pe</p>
                        <p class="text-gray-600">Clave: password123</p>
                    </div>
                    <div class="p-3 bg-gray-50 rounded border border-gray-200">
                        <p class="font-bold text-gray-800">Usuario Cliente:</p>
                        <p class="text-gray-600">Correo: cliente@udh.edu.pe</p>
                        <p class="text-gray-600">Clave: password123</p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-white border-t border-gray-200 py-3 text-center text-xs text-gray-500">
        <p>Lenguaje de Programacion III - Docente: Mg. Omar Sulca Correa - UDH 2026</p>
    </footer>

</body>
</html>
