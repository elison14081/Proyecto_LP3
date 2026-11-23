<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-lg text-gray-800 leading-tight">
                Gestion de Productos (Modulo Administrador)
            </h2>
            <a href="{{ route('admin.productos.crear') }}" class="btn-primary-custom text-xs">
                Nuevo Producto
            </a>
        </div>
    </x-slot>

    @if (session('success'))
        <div class="mb-4 p-3 rounded bg-green-100 border border-green-300 text-green-800 text-xs">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white p-5 rounded border border-gray-200 shadow-sm">
        <h3 class="font-semibold text-sm mb-1" style="color: var(--color-primary);">Catalogo Registrado ({{ $productos->count() }})</h3>
        <p class="text-xs text-gray-500 mb-4">Administra las artesanias disponibles en la base de datos.</p>

        @if ($productos->isEmpty())
            <p class="text-xs text-gray-600 py-6 text-center">No hay productos registrados en el sistema.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead>
                        <tr style="background-color: var(--color-primary); color: white;">
                            <th class="px-4 py-2 text-left">ID</th>
                            <th class="px-4 py-2 text-left">Nombre</th>
                            <th class="px-4 py-2 text-left">Categoria</th>
                            <th class="px-4 py-2 text-left">Origen</th>
                            <th class="px-4 py-2 text-left">Precio</th>
                            <th class="px-4 py-2 text-left">Stock</th>
                            <th class="px-4 py-2 text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach ($productos as $prod)
                            <tr>
                                <td class="px-4 py-2 font-mono text-xs text-gray-600">{{ $prod->id }}</td>
                                <td class="px-4 py-2 font-semibold text-gray-900">{{ $prod->nombre }}</td>
                                <td class="px-4 py-2 text-gray-600">{{ $prod->categoria }}</td>
                                <td class="px-4 py-2 text-gray-600">{{ $prod->origen ?? 'Local' }}</td>
                                <td class="px-4 py-2 font-semibold" style="color: var(--color-accent);">S/. {{ number_format($prod->precio, 2) }}</td>
                                <td class="px-4 py-2">
                                    <span class="px-2 py-0.5 text-xs rounded border {{ $prod->stock <= 5 ? 'bg-red-100 text-red-800 border-red-300' : 'bg-gray-100 text-gray-700 border-gray-300' }}">
                                        {{ $prod->stock }} und.
                                    </span>
                                </td>
                                <td class="px-4 py-2 text-center space-x-1 whitespace-nowrap">
                                    <a href="{{ route('admin.productos.editar', $prod->id) }}" class="btn-secondary-custom btn-sm-custom">
                                        Editar
                                    </a>
                                    <form method="POST" action="{{ route('admin.productos.eliminar', $prod->id) }}" class="inline" onsubmit="return confirm('Desea eliminar este producto?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger-custom btn-sm-custom">
                                            Eliminar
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
