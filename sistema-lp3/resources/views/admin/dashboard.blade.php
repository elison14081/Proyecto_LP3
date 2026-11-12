<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-xl leading-tight" style="color: var(--color-primary);">
                Panel de Administracion
            </h2>
            <span class="text-xs px-2.5 py-1 rounded text-white" style="background-color: var(--color-primary);">
                Modulo Administrador
            </span>
        </div>
    </x-slot>

    <!-- Metricas de resumen del sistema -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white p-4 rounded border border-gray-200 shadow-sm">
            <span class="text-xs text-gray-500 uppercase font-semibold">Total Usuarios</span>
            <p class="text-2xl font-bold mt-1" style="color: var(--color-primary);">{{ $resumen['total_usuarios'] }}</p>
        </div>
        <div class="bg-white p-4 rounded border border-gray-200 shadow-sm">
            <span class="text-xs text-gray-500 uppercase font-semibold">Artesanos Registrados</span>
            <p class="text-2xl font-bold mt-1" style="color: var(--color-accent);">{{ $resumen['total_artesanos'] }}</p>
        </div>
        <div class="bg-white p-4 rounded border border-gray-200 shadow-sm">
            <span class="text-xs text-gray-500 uppercase font-semibold">Clientes Activos</span>
            <p class="text-2xl font-bold mt-1" style="color: var(--color-secondary);">{{ $resumen['total_clientes'] }}</p>
        </div>
        <div class="bg-white p-4 rounded border border-gray-200 shadow-sm">
            <span class="text-xs text-gray-500 uppercase font-semibold">Ventas del Mes</span>
            <p class="text-2xl font-bold mt-1" style="color: var(--color-primary);">{{ $resumen['ventas_mes'] }}</p>
        </div>
    </div>

    <!-- Enlaces rapidos a vistas del modulo -->
    <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-sm">
        <h3 class="text-base font-bold mb-3" style="color: var(--color-primary);">
            Acciones Disponibles para el Administrador
        </h3>
        <p class="text-sm text-gray-600 mb-4">
            Como administrador puedes revisar el listado de usuarios registrados en el sistema o dar de alta nuevas categorias de productos artesanales.
        </p>
        <div class="flex space-x-3">
            <a href="{{ route('admin.usuarios') }}" class="btn-primary-custom text-sm">
                Ir a Tabla de Usuarios
            </a>
            <a href="{{ route('admin.categoria.create') }}" class="btn-accent-custom text-sm">
                Ir a Formulario de Categorias
            </a>
        </div>
    </div>
</x-app-layout>

