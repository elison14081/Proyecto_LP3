<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-lg text-gray-800 leading-tight">
                Registrar Nuevo Producto (Modulo Administrador)
            </h2>
            <a href="{{ route('admin.productos') }}" class="btn-secondary-custom text-xs">
                Volver al Listado
            </a>
        </div>
    </x-slot>

    <div class="max-w-xl mx-auto bg-white p-6 rounded border border-gray-200 shadow-sm">
        <h3 class="font-semibold text-sm mb-1" style="color: var(--color-primary);">Datos de la Artesania</h3>
        <p class="text-xs text-gray-500 mb-4">Complete los campos para registrar el producto en el catalogo.</p>

        @if ($errors->any())
            <div class="mb-4 p-3 rounded bg-red-100 border border-red-300 text-red-700 text-xs">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.productos.guardar') }}">
            @csrf

            <div class="mb-3">
                <label for="nombre" class="block text-xs font-semibold text-gray-700 mb-1">Nombre del Producto</label>
                <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" class="w-full text-sm border-gray-300 rounded shadow-sm" placeholder="Ejemplo: Vasija de Barro Pintada">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-3">
                <div>
                    <label for="categoria" class="block text-xs font-semibold text-gray-700 mb-1">Categoria</label>
                    <select id="categoria" name="categoria" class="w-full text-sm border-gray-300 rounded shadow-sm">
                        <option value="Textiles" {{ old('categoria') === 'Textiles' ? 'selected' : '' }}>Textiles</option>
                        <option value="Ceramica" {{ old('categoria') === 'Ceramica' ? 'selected' : '' }}>Ceramica</option>
                        <option value="Arte Tradicional" {{ old('categoria') === 'Arte Tradicional' ? 'selected' : '' }}>Arte Tradicional</option>
                        <option value="Tallado" {{ old('categoria') === 'Tallado' ? 'selected' : '' }}>Tallado</option>
                        <option value="Joyeria" {{ old('categoria') === 'Joyeria' ? 'selected' : '' }}>Joyeria</option>
                    </select>
                </div>
                <div>
                    <label for="origen" class="block text-xs font-semibold text-gray-700 mb-1">Region de Origen</label>
                    <input type="text" id="origen" name="origen" value="{{ old('origen') }}" class="w-full text-sm border-gray-300 rounded shadow-sm" placeholder="Ejemplo: Huanuco">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-3">
                <div>
                    <label for="precio" class="block text-xs font-semibold text-gray-700 mb-1">Precio (S/.)</label>
                    <input type="number" step="0.01" id="precio" name="precio" value="{{ old('precio') }}" class="w-full text-sm border-gray-300 rounded shadow-sm" placeholder="0.00">
                </div>
                <div>
                    <label for="stock" class="block text-xs font-semibold text-gray-700 mb-1">Stock Inicial</label>
                    <input type="number" id="stock" name="stock" value="{{ old('stock', 10) }}" class="w-full text-sm border-gray-300 rounded shadow-sm">
                </div>
            </div>

            <div class="mb-4">
                <label for="descripcion" class="block text-xs font-semibold text-gray-700 mb-1">Descripcion</label>
                <textarea id="descripcion" name="descripcion" rows="3" class="w-full text-sm border-gray-300 rounded shadow-sm" placeholder="Detalle sobre el material o elaboracion">{{ old('descripcion') }}</textarea>
            </div>

            <div class="flex justify-end space-x-2 pt-2 border-t border-gray-100">
                <a href="{{ route('admin.productos') }}" class="btn-secondary-custom text-xs">Cancelar</a>
                <button type="submit" class="btn-primary-custom text-xs">Guardar Producto</button>
            </div>
        </form>
    </div>
</x-app-layout>
