<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-xl leading-tight" style="color: var(--color-primary);">
                Panel del Artesano (Taller Digital)
            </h2>
            <span class="text-xs px-2.5 py-1 rounded text-white" style="background-color: var(--color-accent);">
                Modulo Artesano
            </span>
        </div>
    </x-slot>

    <!-- Resumen de estado de la tienda del artesano -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white p-4 rounded border border-gray-200 shadow-sm">
            <span class="text-xs text-gray-500 uppercase font-semibold">Productos Publicados</span>
            <p class="text-2xl font-bold mt-1" style="color: var(--color-primary);">{{ $metricas['productos_publicados'] }}</p>
        </div>
        <div class="bg-white p-4 rounded border border-gray-200 shadow-sm">
            <span class="text-xs text-gray-500 uppercase font-semibold">Pedidos Pendientes</span>
            <p class="text-2xl font-bold mt-1" style="color: var(--color-accent);">{{ $metricas['pedidos_pendientes'] }}</p>
        </div>
        <div class="bg-white p-4 rounded border border-gray-200 shadow-sm">
            <span class="text-xs text-gray-500 uppercase font-semibold">Ventas del Mes</span>
            <p class="text-2xl font-bold mt-1" style="color: var(--color-secondary);">{{ $metricas['ingresos_mes'] }}</p>
        </div>
        <div class="bg-white p-4 rounded border border-gray-200 shadow-sm">
            <span class="text-xs text-gray-500 uppercase font-semibold">Calificacion</span>
            <p class="text-2xl font-bold mt-1 text-yellow-600">{{ $metricas['calificacion_promedio'] }}</p>
        </div>
    </div>

    <!-- Enlaces a operaciones del artesano -->
    <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-sm">
        <h3 class="text-base font-bold mb-3" style="color: var(--color-primary);">
            Gestion de Catalogo Artesanal
        </h3>
        <p class="text-sm text-gray-600 mb-4">
            Desde este panel puedes consultar la disponibilidad de tus piezas artesanales o publicar un nuevo producto para exhibirlo a compradores de todo el pais.
        </p>
        <div class="flex space-x-3">
            <a href="{{ route('artesano.productos') }}" class="btn-primary-custom text-sm">
                Ver Tabla de Productos
            </a>
            <a href="{{ route('artesano.producto.create') }}" class="btn-accent-custom text-sm">
                Publicar Nuevo Producto
            </a>
        </div>
    </div>
</x-app-layout>

