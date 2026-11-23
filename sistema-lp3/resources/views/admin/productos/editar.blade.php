<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-lg text-gray-800 leading-tight">
                Editar Producto (Modulo Administrador)
            </h2>
            <a href="{{ route('admin.productos') }}" class="btn-secondary-custom text-xs">
                Volver al Listado
            </a>
        </div>
    </x-slot>

    <div class="max-w-xl mx-auto bg-white p-6 rounded border border-gray-200 shadow-sm">
        <h3 class="font-semibold text-sm mb-1" style="color: var(--color-primary);">Modificar Datos: {{ $producto->nombre }}</h3>
        <p class="text-xs text-gray-500 mb-4">Actualice el precio, stock o detalles de la artesania.</p>

        @if ($errors->any())
            <div class="mb-4 p-3 rounded bg-red-100 border border-red-300 text-red-700 text-xs">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.productos.actualizar', $producto->id) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="nombre" class="block text-xs font-semibold text-gray-700 mb-1">Nombre del Producto</label>
                <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $producto->nombre) }}" class="w-full text-sm border-gray-300 rounded shadow-sm">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-3">
                <div>
                    <label for="categoria" class="block text-xs font-semibold text-gray-700 mb-1">Categoria</label>
                    <select id="categoria" name="categoria" class="w-full text-sm border-gray-300 rounded shadow-sm">
                        @foreach (['Textiles', 'Ceramica', 'Arte Tradicional', 'Tallado', 'Joyeria'] as $cat)
                            <option value="{{ $cat }}" {{ old('categoria', $producto->categoria) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="origen" class="block text-xs font-semibold text-gray-700 mb-1">Region de Origen</label>
                    <input type="text" id="origen" name="origen" value="{{ old('origen', $producto->origen) }}" class="w-full text-sm border-gray-300 rounded shadow-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-3">
                <div>
                    <label for="precio" class="block text-xs font-semibold text-gray-700 mb-1">Precio (S/.)</label>
                    <input type="number" step="0.01" id="precio" name="precio" value="{{ old('precio', $producto->precio) }}" class="w-full text-sm border-gray-300 rounded shadow-sm">
                </div>
                <div>
                    <label for="stock" class="block text-xs font-semibold text-gray-700 mb-1">Stock Disponible</label>
                    <input type="number" id="stock" name="stock" value="{{ old('stock', $producto->stock) }}" class="w-full text-sm border-gray-300 rounded shadow-sm">
                </div>
            </div>

            <div class="mb-4">
                <label for="descripcion" class="block text-xs font-semibold text-gray-700 mb-1">Descripcion</label>
                <textarea id="descripcion" name="descripcion" rows="3" class="w-full text-sm border-gray-300 rounded shadow-sm">{{ old('descripcion', $producto->descripcion) }}</textarea>
            </div>

            <div class="flex justify-end space-x-2 pt-2 border-t border-gray-100">
                <a href="{{ route('admin.productos') }}" class="btn-secondary-custom text-xs">Cancelar</a>
                <button type="submit" class="btn-primary-custom text-xs">Actualizar Producto</button>
            </div>
        </form>
    </div>
</x-app-layout>
