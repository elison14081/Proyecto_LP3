<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-lg text-gray-800 leading-tight">
                Catalogo de Artesanias
            </h2>
            <div class="space-x-2">
                <a href="{{ route('cliente.carrito') }}" class="btn-secondary-custom text-xs">
                    Ver Carrito ({{ count(session('carrito', [])) }})
                </a>
                <a href="{{ route('cliente.formulario') }}" class="btn-primary-custom text-xs">
                    Pedido Directo
                </a>
            </div>
        </div>
    </x-slot>

    @if (session('success'))
        <div class="mb-4 p-3 rounded bg-green-100 border border-green-300 text-green-800 text-xs">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-4 p-3 rounded bg-red-100 border border-red-300 text-red-800 text-xs">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white p-5 rounded border border-gray-200 shadow-sm mb-6">
        <form method="GET" action="{{ route('cliente.productos') }}" class="mb-5 pb-4 border-b border-gray-200">
            <div class="flex flex-wrap items-end gap-3">
                <div class="w-full sm:w-48">
                    <label for="categoria" class="block text-xs font-semibold text-gray-700 mb-1">Filtrar por Categoria</label>
                    <select id="categoria" name="categoria" class="w-full text-xs border-gray-300 rounded shadow-sm">
                        <option value="">Todas las categorias</option>
                        @foreach ($categorias as $cat)
                            <option value="{{ $cat }}" {{ request('categoria') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="w-full sm:w-64">
                    <label for="buscar" class="block text-xs font-semibold text-gray-700 mb-1">Buscar por Nombre u Origen</label>
                    <input type="text" id="buscar" name="buscar" value="{{ request('buscar') }}" placeholder="Ejemplo: Poncho, Puno..." class="w-full text-xs border-gray-300 rounded shadow-sm">
                </div>
                <div class="flex space-x-2">
                    <button type="submit" class="btn-primary-custom text-xs">Filtrar</button>
                    @if (request()->hasAny(['categoria', 'buscar']))
                        <a href="{{ route('cliente.productos') }}" class="btn-secondary-custom text-xs">Limpiar</a>
                    @endif
                </div>
            </div>
        </form>

        <h3 class="font-semibold text-sm mb-1" style="color: var(--color-primary);">Productos Disponibles ({{ $productos->count() }})</h3>
        <p class="text-xs text-gray-500 mb-4">Listado de artesanias tradicionales registradas en la base de datos.</p>

        @if ($productos->isEmpty())
            <div class="text-center py-6 bg-gray-50 rounded border border-gray-200">
                <p class="text-xs text-gray-600 mb-2">No se encontraron productos que coincidan con los criterios de busqueda.</p>
                <a href="{{ route('cliente.productos') }}" class="btn-secondary-custom text-xs">Ver todas las artesanias</a>
            </div>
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
                            <th class="px-4 py-2 text-center">Acciones</th>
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
                                <td class="px-4 py-2 text-center space-x-1 whitespace-nowrap">
                                    @if ($producto->stock > 0)
                                        <form method="POST" action="{{ route('cliente.carrito.agregar') }}" class="inline-flex items-center space-x-1">
                                            @csrf
                                            <input type="hidden" name="producto_id" value="{{ $producto->id }}">
                                            <input type="hidden" name="cantidad" value="1">
                                            <button type="submit" class="btn-primary-custom btn-sm-custom">
                                                Agregar
                                            </button>
                                        </form>
                                        <a href="{{ route('cliente.formulario', ['producto_id' => $producto->id]) }}" class="btn-secondary-custom btn-sm-custom">
                                            Pedir
                                        </a>
                                    @else
                                        <span class="px-2 py-0.5 text-xs rounded bg-red-100 text-red-700 border border-red-200">Sin stock</span>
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
