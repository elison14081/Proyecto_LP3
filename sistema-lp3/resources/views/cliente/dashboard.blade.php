<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-xl leading-tight" style="color: var(--color-primary);">
                Panel del Comprador
            </h2>
            <span class="text-xs px-2.5 py-1 rounded text-white" style="background-color: var(--color-secondary);">
                Modulo Cliente
            </span>
        </div>
    </x-slot>

    <!-- Resumen de compras -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white p-4 rounded border border-gray-200 shadow-sm">
            <span class="text-xs text-gray-500 uppercase font-semibold">Pedidos Activos</span>
            <p class="text-2xl font-bold mt-1" style="color: var(--color-primary);">{{ $resumen['pedidos_activos'] }}</p>
        </div>
        <div class="bg-white p-4 rounded border border-gray-200 shadow-sm">
            <span class="text-xs text-gray-500 uppercase font-semibold">Compras Realizadas</span>
            <p class="text-2xl font-bold mt-1" style="color: var(--color-secondary);">{{ $resumen['compras_realizadas'] }}</p>
        </div>
        <div class="bg-white p-4 rounded border border-gray-200 shadow-sm">
            <span class="text-xs text-gray-500 uppercase font-semibold">Artesanos Seguidos</span>
            <p class="text-2xl font-bold mt-1" style="color: var(--color-accent);">{{ $resumen['artesanos_seguidos'] }}</p>
        </div>
        <div class="bg-white p-4 rounded border border-gray-200 shadow-sm">
            <span class="text-xs text-gray-500 uppercase font-semibold">Inversion en Artesanias</span>
            <p class="text-2xl font-bold mt-1" style="color: var(--color-primary);">{{ $resumen['total_invertido'] }}</p>
        </div>
    </div>

    <!-- Acciones del cliente -->
    <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-sm">
        <h3 class="text-base font-bold mb-3" style="color: var(--color-primary);">
            Actividad de Compras y Pedidos
        </h3>
        <p class="text-sm text-gray-600 mb-4">
            Revisa el estado de entrega de tus compras artesanales o solicita un nuevo pedido personalizado a tu artesano preferido.
        </p>
        <div class="flex space-x-3">
            <a href="{{ route('cliente.pedidos') }}" class="btn-primary-custom text-sm">
                Ver Historial de Pedidos
            </a>
            <a href="{{ route('cliente.pedido.create') }}" class="btn-accent-custom text-sm">
                Realizar Pedido Personalizado
            </a>
        </div>
    </div>
</x-app-layout>

