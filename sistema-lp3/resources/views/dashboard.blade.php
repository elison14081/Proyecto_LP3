<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-xl leading-tight" style="color: var(--color-primary);">
                Panel Principal (Dashboard)
            </h2>
            <span class="px-3 py-1 text-xs font-semibold rounded text-white" style="background-color: var(--color-secondary);">
                Sesion activa como: {{ ucfirst(Auth::user()->role) }}
            </span>
        </div>
    </x-slot>

    <!-- Tarjeta de bienvenida -->
    <div class="bg-white overflow-hidden shadow-sm rounded-lg border border-gray-200 p-6 mb-6">
        <h3 class="text-lg font-bold mb-2" style="color: var(--color-primary);">
            Bienvenido al sistema, {{ Auth::user()->name }}
        </h3>
        <p class="text-sm text-gray-600 mb-4">
            Has iniciado sesion correctamente con el correo <strong>{{ Auth::user()->email }}</strong>. A continuacion tienes acceso a los modulos y operaciones correspondientes a tu rol de <strong>{{ ucfirst(Auth::user()->role) }}</strong>.
        </p>

        <!-- Accesos directos segun rol -->
        @if (Auth::user()->isAdmin())
            <div class="mt-4 p-4 bg-gray-50 rounded border border-gray-200">
                <h4 class="font-semibold text-sm mb-3" style="color: var(--color-primary);">Operaciones de Administracion:</h4>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('admin.dashboard') }}" class="btn-primary-custom text-sm">
                        Ver Metricas de Administrador
                    </a>
                    <a href="{{ route('admin.usuarios') }}" class="btn-secondary-custom text-sm">
                        Tabla de Usuarios Registrados
                    </a>
                    <a href="{{ route('admin.categoria.create') }}" class="btn-accent-custom text-sm">
                        Formulario de Nueva Categoria
                    </a>
                </div>
            </div>
        @endif

        @if (Auth::user()->isArtesano())
            <div class="mt-4 p-4 bg-gray-50 rounded border border-gray-200">
                <h4 class="font-semibold text-sm mb-3" style="color: var(--color-primary);">Operaciones de Artesano:</h4>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('artesano.dashboard') }}" class="btn-primary-custom text-sm">
                        Ver Metricas de Taller
                    </a>
                    <a href="{{ route('artesano.productos') }}" class="btn-secondary-custom text-sm">
                        Tabla de Mis Productos
                    </a>
                    <a href="{{ route('artesano.producto.create') }}" class="btn-accent-custom text-sm">
                        Formulario de Publicar Producto
                    </a>
                </div>
            </div>
        @endif

        @if (Auth::user()->isCliente())
            <div class="mt-4 p-4 bg-gray-50 rounded border border-gray-200">
                <h4 class="font-semibold text-sm mb-3" style="color: var(--color-primary);">Operaciones de Comprador:</h4>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('cliente.dashboard') }}" class="btn-primary-custom text-sm">
                        Ver Mi Resumen de Compras
                    </a>
                    <a href="{{ route('cliente.pedidos') }}" class="btn-secondary-custom text-sm">
                        Tabla de Mis Pedidos
                    </a>
                    <a href="{{ route('cliente.pedido.create') }}" class="btn-accent-custom text-sm">
                        Formulario de Nuevo Pedido
                    </a>
                </div>
            </div>
        @endif
    </div>

    <!-- Informacion de arquitectura del hito -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white p-5 rounded-lg border border-gray-200 shadow-sm">
            <h4 class="font-bold text-sm mb-2" style="color: var(--color-primary);">Control de Acceso (Middleware)</h4>
            <p class="text-xs text-gray-600 leading-relaxed">
                Las rutas privadas de cada modulo estan protegidas por el middleware <code>CheckRole</code>. Si un usuario intenta ingresar a una URL no permitida para su rol, recibira una respuesta de error 403.
            </p>
        </div>
        <div class="bg-white p-5 rounded-lg border border-gray-200 shadow-sm">
            <h4 class="font-bold text-sm mb-2" style="color: var(--color-primary);">Vistas sin acceso a Base de Datos</h4>
            <p class="text-xs text-gray-600 leading-relaxed">
                Cumpliendo el alcance del Hito 1, los listados mostrados en las tablas operan con arreglos estaticos pasados directamente desde sus respectivos controladores bajo el patron MVC.
            </p>
        </div>
    </div>
</x-app-layout>
