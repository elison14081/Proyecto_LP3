<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-lg text-gray-800 leading-tight">
                Mis Pedidos (Modulo Cliente)
            </h2>
            <div class="space-x-2">
                <a href="{{ route('cliente.productos') }}" class="btn-secondary-custom text-xs">
                    Ver Catalogo
                </a>
                <a href="{{ route('cliente.formulario') }}" class="btn-primary-custom text-xs">
                    Nuevo Pedido
                </a>
            </div>
        </div>
    </x-slot>

    @if (session('success'))
        <div class="mb-4 p-3 rounded bg-green-100 border border-green-300 text-green-800 text-xs">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white p-5 rounded border border-gray-200 shadow-sm">
        <h3 class="font-semibold text-sm mb-1" style="color: var(--color-primary);">Historial de Pedidos Realizados</h3>
        <p class="text-xs text-gray-500 mb-4">Registros obtenidos en tiempo real desde la base de datos.</p>

        @if ($pedidos->isEmpty())
            <div class="text-center py-8">
                <p class="text-sm text-gray-500 mb-3">Aun no has registrado ningun pedido en el sistema.</p>
                <a href="{{ route('cliente.formulario') }}" class="btn-primary-custom text-xs">
                    Registrar mi primer pedido
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead>
                        <tr style="background-color: var(--color-primary); color: white;">
                            <th class="px-4 py-2 text-left">Codigo</th>
                            <th class="px-4 py-2 text-left">Producto</th>
                            <th class="px-4 py-2 text-left">Cant.</th>
                            <th class="px-4 py-2 text-left">P. Unitario</th>
                            <th class="px-4 py-2 text-left">Total</th>
                            <th class="px-4 py-2 text-left">Estado</th>
                            <th class="px-4 py-2 text-left">Fecha</th>
                            <th class="px-4 py-2 text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach ($pedidos as $pedido)
                            <tr>
                                <td class="px-4 py-2 font-mono text-xs font-semibold text-gray-700">{{ $pedido->codigo }}</td>
                                <td class="px-4 py-2 font-medium text-gray-900">{{ $pedido->nombre_producto }}</td>
                                <td class="px-4 py-2 text-gray-600">{{ $pedido->cantidad }}</td>
                                <td class="px-4 py-2 text-gray-600">S/. {{ number_format($pedido->precio_unitario, 2) }}</td>
                                <td class="px-4 py-2 font-semibold" style="color: var(--color-accent);">S/. {{ number_format($pedido->total, 2) }}</td>
                                <td class="px-4 py-2">
                                    <span class="px-2 py-0.5 text-xs rounded border {{ $pedido->estado === 'Entregado' ? 'bg-green-100 text-green-800 border-green-300' : ($pedido->estado === 'Cancelado' ? 'bg-red-100 text-red-800 border-red-300' : 'bg-yellow-100 text-yellow-800 border-yellow-300') }}">
                                        {{ $pedido->estado }}
                                    </span>
                                </td>
                                <td class="px-4 py-2 text-xs text-gray-500">
                                    {{ $pedido->created_at ? $pedido->created_at->format('d/m/Y') : '-' }}
                                </td>
                                <td class="px-4 py-2 text-center space-x-1 whitespace-nowrap">
                                    <a href="{{ route('cliente.pedidos.show', $pedido->id) }}" class="btn-secondary-custom btn-sm-custom">
                                        Detalle
                                    </a>
                                    <a href="{{ route('cliente.pedidos.comprobante', $pedido->id) }}" class="btn-primary-custom btn-sm-custom">
                                        Comprobante
                                    </a>
                                    @if ($pedido->estado === 'Pendiente')
                                        <form method="POST" action="{{ route('cliente.pedidos.cancelar', $pedido->id) }}" class="inline" onsubmit="return confirm('Desea cancelar este pedido?');">
                                            @csrf
                                            <button type="submit" class="btn-danger-custom btn-sm-custom">
                                                Cancelar
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-app-layout>
