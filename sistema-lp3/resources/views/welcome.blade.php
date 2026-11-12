<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Marketplace de Productos Artesanales</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased min-h-screen flex flex-col justify-between" style="background-color: var(--color-background); color: var(--color-text);">

    <header class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <span class="font-bold text-base" style="color: var(--color-primary);">Marketplace Artesanal</span>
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

    <main class="py-12">
        <div class="max-w-3xl mx-auto px-4">
            <div class="bg-white p-8 rounded border border-gray-200 shadow-sm text-center">
                <h1 class="text-2xl font-bold mb-3" style="color: var(--color-primary);">Marketplace de Productos Artesanales</h1>
                <p class="text-sm text-gray-600 mb-6">
                    Plataforma web para conectar productores de artesanias locales con compradores interesados en productos tradicionales hechos a mano.
                </p>
                <div class="flex justify-center space-x-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn-primary-custom text-sm">Ingresar al Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn-primary-custom text-sm">Iniciar Sesion</a>
                        <a href="{{ route('register') }}" class="btn-secondary-custom text-sm">Crear Cuenta</a>
                    @endauth
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-white border-t border-gray-200 py-3 text-center text-xs text-gray-500">
        <p>Marketplace de Productos Artesanales</p>
    </footer>

</body>
</html>
