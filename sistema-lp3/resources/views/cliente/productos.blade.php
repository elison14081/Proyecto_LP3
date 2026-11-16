<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-lg text-gray-800 leading-tight">
                Catalogo de Artesanias
            </h2>
            <a href="{{ route('cliente.formulario') }}" class="btn-primary-custom text-xs">
                Solicitar Pedido Personalizado
            </a>
        </div>
    </x-slot>

    <div class="bg-white p-5 rounded border border-gray-200 shadow-sm mb-6">
        <h3 class="font-semibold text-sm mb-1" style="color: var(--color-primary);">Productos Artesanales Disponibles</h3>
        <p class="text-xs text-gray-500 mb-4">Listado de productos registrados en la base de datos del marketplace.</p>

        @if ($productos->isEmpty())
            <p class="text-sm text-gray-600 py-4 text-center">No hay productos registrados en el catalogo actualmente.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead>
                        <tr style="background-color: var(--color-primary); color: white;">
                            <th class="px-4 py-2 text-left">ID</th>
                            <th class="px-4 py-2 text-left">Nombre de la Artesania</th>
                            <th class="px-4 py-2 text-left">Categoria</th>
                            <th class="px-4 py-2 text-left">Origen</th>
                            <th class="px-4 py-2 text-left">Precio Unitario</th>
                            <th class="px-4 py-2 text-left">Stock</th>
                            <th class="px-4 py-2 text-center">Accion</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach ($productos as $producto)
                            <tr>
                                <td class="px-4 py-2 font-mono text-xs text-gray-600">{{ $producto->id }}</td>
                                <td class="px-4 py-2 font-semibold text-gray-800">{{ $producto->nombre }}</td>
                                <td class="px-4 py-2 text-gray-600">{{ $producto->categoria }}</td>
                                <td class="px-4 py-2 text-gray-600">{{ $producto->origen ?? 'Local' }}</td>
                                <td class="px-4 py-2 font-semibold" style="color: var(--color-accent);">S/. {{ number_format($producto->precio, 2) }}</td>
                                <td class="px-4 py-2 text-gray-600">{{ $producto->stock }} und.</td>
                                <td class="px-4 py-2 text-center">
                                    <a href="{{ route('cliente.formulario', ['producto_id' => $producto->id]) }}" class="btn-secondary-custom text-xs">
                                        Pedir
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-app-layout>

