<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 - Acceso Denegado</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased min-h-screen flex flex-col justify-between" style="background-color: var(--color-background); color: var(--color-text);">

    <header class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <span class="font-bold text-lg" style="color: var(--color-primary);">Marketplace Artesanal</span>
            <span class="text-xs px-2 py-0.5 rounded text-white bg-red-600">Error 403</span>
        </div>
    </header>

    <main class="py-16">
        <div class="max-w-xl mx-auto bg-white p-8 rounded-lg border border-red-200 shadow-sm text-center">
            <div class="inline-block p-3 rounded-full bg-red-100 text-red-700 font-bold text-2xl mb-4">
                403
            </div>
            <h1 class="text-2xl font-bold mb-3" style="color: var(--color-primary);">
                Acceso No Autorizado
            </h1>
            <p class="text-sm text-gray-600 mb-6">
                {{ $exception->getMessage() ?: 'No cuentas con los permisos requeridos para acceder a esta seccion del sistema. Tu rol actual no tiene autorizacion para esta ruta.' }}
            </p>

            <div class="p-3 bg-gray-50 rounded border border-gray-200 text-xs text-gray-500 mb-6 text-left">
                <p><strong>Nota de seguridad:</strong> El sistema aplica proteccion mediante middleware a nivel de servidor. Las restricciones no son solo a nivel visual en los menus, sino tambien en cada ruta HTTP.</p>
            </div>

            <div class="flex justify-center space-x-3">
                <a href="{{ route('dashboard') }}" class="btn-primary-custom text-sm">
                    Volver a mi Dashboard
                </a>
                <a href="{{ url('/') }}" class="btn-secondary-custom text-sm">
                    Ir a Inicio
                </a>
            </div>
        </div>
    </main>

    <footer class="bg-white border-t border-gray-200 py-4 text-center text-xs text-gray-500">
        <p>Marketplace de Productos Artesanales - UDH 2026</p>
    </footer>

</body>
</html>

