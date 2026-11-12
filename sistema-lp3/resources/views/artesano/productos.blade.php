<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-xl leading-tight" style="color: var(--color-primary);">
                Catalogo de Productos Artesanales
            </h2>
            <a href="{{ route('artesano.producto.create') }}" class="btn-accent-custom text-xs">
                Registrar Nuevo Producto
            </a>
        </div>
    </x-slot>

    <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden p-6">
        <div class="flex justify-between items-center mb-4">
            <div>
                <h3 class="font-bold text-base" style="color: var(--color-primary);">Inventario de Piezas Registradas</h3>
                <p class="text-xs text-gray-500">Muestra las artesanias en catalogo como ejemplo estatico desde el controlador.</p>
            </div>
            <a href="{{ route('artesano.dashboard') }}" class="text-sm underline text-gray-600 hover:text-gray-900">
                Volver al Panel
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead>
                    <tr style="background-color: var(--color-primary); color: #ffffff;">
                        <th class="px-4 py-2.5 text-left font-medium">Codigo</th>
                        <th class="px-4 py-2.5 text-left font-medium">Nombre de la Pieza</th>
                        <th class="px-4 py-2.5 text-left font-medium">Categoria</th>
                        <th class="px-4 py-2.5 text-left font-medium">Region de Origen</th>
                        <th class="px-4 py-2.5 text-left font-medium">Precio Unitario</th>
                        <th class="px-4 py-2.5 text-left font-medium">Stock</th>
                        <th class="px-4 py-2.5 text-left font-medium">Estado</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    @forelse ($productos as $producto)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-2.5 font-mono text-xs text-gray-600">ART-{{ $producto['id'] }}</td>
                            <td class="px-4 py-2.5 font-medium text-gray-800">{{ $producto['nombre'] }}</td>
                            <td class="px-4 py-2.5 text-gray-600">{{ $producto['categoria'] }}</td>
                            <td class="px-4 py-2.5 text-gray-600">{{ $producto['region'] }}</td>
                            <td class="px-4 py-2.5 font-semibold text-gray-800">{{ $producto['precio'] }}</td>
                            <td class="px-4 py-2.5 text-gray-700">{{ $producto['stock'] }} und.</td>
                            <td class="px-4 py-2.5">
                                @if ($producto['estado'] === 'Disponible')
                                    <span class="px-2 py-0.5 text-xs rounded bg-green-100 text-green-800 font-medium">Disponible</span>
                                @elseif ($producto['estado'] === 'Bajo Stock')
                                    <span class="px-2 py-0.5 text-xs rounded bg-yellow-100 text-yellow-800 font-medium">Bajo Stock</span>
                                @else
                                    <span class="px-2 py-0.5 text-xs rounded bg-red-100 text-red-800 font-medium">Agotado</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-4 text-center text-gray-500">No hay productos registrados en el taller.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>

