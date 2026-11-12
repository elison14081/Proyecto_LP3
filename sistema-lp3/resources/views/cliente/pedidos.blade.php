<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-xl leading-tight" style="color: var(--color-primary);">
                Mis Pedidos de Artesanias
            </h2>
            <a href="{{ route('cliente.pedido.create') }}" class="btn-accent-custom text-xs">
                Nuevo Pedido
            </a>
        </div>
    </x-slot>

    <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden p-6">
        <div class="flex justify-between items-center mb-4">
            <div>
                <h3 class="font-bold text-base" style="color: var(--color-primary);">Historial de Compras del Cliente</h3>
                <p class="text-xs text-gray-500">Muestra los pedidos realizados como ejemplo estatico desde el controlador.</p>
            </div>
            <a href="{{ route('cliente.dashboard') }}" class="text-sm underline text-gray-600 hover:text-gray-900">
                Volver al Panel
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead>
                    <tr style="background-color: var(--color-primary); color: #ffffff;">
                        <th class="px-4 py-2.5 text-left font-medium">Numero Pedido</th>
                        <th class="px-4 py-2.5 text-left font-medium">Pieza Solicitada</th>
                        <th class="px-4 py-2.5 text-left font-medium">Taller / Artesano</th>
                        <th class="px-4 py-2.5 text-left font-medium">Cantidad</th>
                        <th class="px-4 py-2.5 text-left font-medium">Monto Total</th>
                        <th class="px-4 py-2.5 text-left font-medium">Fecha</th>
                        <th class="px-4 py-2.5 text-left font-medium">Estado</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    @forelse ($pedidos as $pedido)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-2.5 font-mono text-xs text-gray-600">{{ $pedido['codigo'] }}</td>
                            <td class="px-4 py-2.5 font-medium text-gray-800">{{ $pedido['producto'] }}</td>
                            <td class="px-4 py-2.5 text-gray-600">{{ $pedido['artesano'] }}</td>
                            <td class="px-4 py-2.5 text-gray-700">{{ $pedido['cantidad'] }}</td>
                            <td class="px-4 py-2.5 font-semibold text-gray-800">{{ $pedido['total'] }}</td>
                            <td class="px-4 py-2.5 text-gray-500">{{ $pedido['fecha'] }}</td>
                            <td class="px-4 py-2.5">
                                @if ($pedido['estado'] === 'Entregado')
                                    <span class="px-2 py-0.5 text-xs rounded bg-green-100 text-green-800 font-medium">Entregado</span>
                                @elseif ($pedido['estado'] === 'En Camino')
                                    <span class="px-2 py-0.5 text-xs rounded bg-blue-100 text-blue-800 font-medium">En Camino</span>
                                @elseif ($pedido['estado'] === 'Preparando envio')
                                    <span class="px-2 py-0.5 text-xs rounded bg-purple-100 text-purple-800 font-medium">En Preparacion</span>
                                @else
                                    <span class="px-2 py-0.5 text-xs rounded bg-yellow-100 text-yellow-800 font-medium">Pendiente</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-4 text-center text-gray-500">No registras compras en tu historial.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>

