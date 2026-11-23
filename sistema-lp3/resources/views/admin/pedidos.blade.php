<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-lg text-gray-800 leading-tight">
                Gestion de Pedidos (Modulo Administrador)
            </h2>
            <a href="{{ route('admin.usuarios') }}" class="btn-secondary-custom text-xs">
                Ver Usuarios
            </a>
        </div>
    </x-slot>

    @if (session('success'))
        <div class="mb-4 p-3 rounded bg-green-100 border border-green-300 text-green-800 text-xs">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white p-5 rounded border border-gray-200 shadow-sm">
        <h3 class="font-semibold text-sm mb-1" style="color: var(--color-primary);">Supervision Global de Pedidos</h3>
        <p class="text-xs text-gray-500 mb-4">Listado de todos los pedidos registrados por los clientes en la plataforma.</p>

        @if ($pedidos->isEmpty())
            <p class="text-xs text-gray-600 py-6 text-center">No existen pedidos registrados en el sistema.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead>
                        <tr style="background-color: var(--color-primary); color: white;">
                            <th class="px-4 py-2 text-left">Codigo</th>
                            <th class="px-4 py-2 text-left">Cliente</th>
                            <th class="px-4 py-2 text-left">Producto</th>
                            <th class="px-4 py-2 text-left">Cant.</th>
                            <th class="px-4 py-2 text-left">Total</th>
                            <th class="px-4 py-2 text-left">Pago</th>
                            <th class="px-4 py-2 text-left">Direccion</th>
                            <th class="px-4 py-2 text-left">Estado Actual</th>
                            <th class="px-4 py-2 text-center">Actualizar Estado</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach ($pedidos as $p)
                            <tr>
                                <td class="px-4 py-2 font-mono text-xs font-semibold text-gray-700">{{ $p->codigo }}</td>
                                <td class="px-4 py-2 text-gray-900 font-medium">{{ $p->user ? $p->user->name : 'Cliente' }}</td>
                                <td class="px-4 py-2 text-gray-700">{{ $p->nombre_producto }}</td>
                                <td class="px-4 py-2 text-gray-600">{{ $p->cantidad }}</td>
                                <td class="px-4 py-2 font-semibold" style="color: var(--color-accent);">S/. {{ number_format($p->total, 2) }}</td>
                                <td class="px-4 py-2 text-xs text-gray-600">{{ $p->metodo_pago }}</td>
                                <td class="px-4 py-2 text-xs text-gray-600">{{ $p->direccion_envio }}</td>
                                <td class="px-4 py-2">
                                    <span class="px-2 py-0.5 text-xs rounded border {{ $p->estado === 'Entregado' ? 'bg-green-100 text-green-800 border-green-300' : ($p->estado === 'Cancelado' ? 'bg-red-100 text-red-800 border-red-300' : 'bg-yellow-100 text-yellow-800 border-yellow-300') }}">
                                        {{ $p->estado }}
                                    </span>
                                </td>
                                <td class="px-4 py-2 text-center">
                                    <form method="POST" action="{{ route('admin.pedidos.estado', $p->id) }}" class="inline-flex items-center space-x-1">
                                        @csrf
                                        <select name="estado" class="text-xs border-gray-300 rounded p-1">
                                            <option value="Pendiente" {{ $p->estado === 'Pendiente' ? 'selected' : '' }}>Pendiente</option>
                                            <option value="En camino" {{ $p->estado === 'En camino' ? 'selected' : '' }}>En camino</option>
                                            <option value="Entregado" {{ $p->estado === 'Entregado' ? 'selected' : '' }}>Entregado</option>
                                            <option value="Cancelado" {{ $p->estado === 'Cancelado' ? 'selected' : '' }}>Cancelado</option>
                                        </select>
                                        <button type="submit" class="btn-secondary-custom btn-sm-custom">
                                            Guardar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-app-layout>

