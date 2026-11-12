<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Error 403 - Acceso Denegado</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased min-h-screen flex flex-col justify-between" style="background-color: var(--color-background); color: var(--color-text);">

    <header class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <span class="font-bold text-base" style="color: var(--color-primary);">Marketplace Artesanal</span>
            <span class="text-xs px-2 py-0.5 rounded bg-red-100 text-red-700 font-bold border border-red-300">HTTP 403</span>
        </div>
    </header>

    <main class="py-12">
        <div class="max-w-md mx-auto bg-white p-6 rounded border border-gray-200 shadow-sm text-center">
            <div class="text-3xl font-bold text-red-600 mb-2">403</div>
            <h1 class="text-lg font-bold mb-2" style="color: var(--color-primary);">Acceso Denegado</h1>
            <p class="text-sm text-gray-600 mb-6">
                No tienes permisos para acceder a esta seccion. Tu tipo de usuario no tiene acceso a esta ruta.
            </p>
            <div>
                <a href="{{ route('dashboard') }}" class="btn-primary-custom text-sm">Volver al Dashboard</a>
            </div>
        </div>
    </main>

    <footer class="bg-white border-t border-gray-200 py-3 text-center text-xs text-gray-500">
        <p>Lenguaje de Programacion III - UDH 2026</p>
    </footer>

</body>
</html>
