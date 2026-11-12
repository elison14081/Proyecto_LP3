<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-xl leading-tight" style="color: var(--color-primary);">
                Publicar Nuevo Producto Artesanal
            </h2>
            <a href="{{ route('artesano.dashboard') }}" class="text-sm underline text-gray-600 hover:text-gray-900">
                Volver al Panel
            </a>
        </div>
    </x-slot>

    <div class="max-w-3xl mx-auto bg-white p-6 rounded-lg border border-gray-200 shadow-sm">
        <div class="mb-6">
            <h3 class="font-bold text-base" style="color: var(--color-primary);">Formulario de Registro de Producto</h3>
            <p class="text-xs text-gray-500">Ingresa los datos correspondientes a la pieza artesanal para su publicacion en el catalogo.</p>
        </div>

        <!-- Errores de validacion -->
        @if ($errors->any())
            <div class="mb-4 p-3 rounded bg-red-100 border border-red-300 text-red-800 text-sm">
                <p class="font-bold">Corrige los siguientes datos:</p>
                <ul class="list-disc list-inside text-xs mt-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('artesano.producto.store') }}">
            @csrf

            <!-- Nombre de la pieza -->
            <div class="mb-4">
                <label for="nombre" class="block text-sm font-medium text-gray-700 mb-1">
                    Nombre del Producto Artesanal <span class="text-red-500">*</span>
                </label>
                <input type="text"
                       id="nombre"
                       name="nombre"
                       value="{{ old('nombre') }}"
                       class="w-full text-sm border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('nombre') border-red-500 @enderror"
                       placeholder="Ejemplo: Poncho Cusqueño con Hilos de Alpaca">
                @error('nombre')
                    <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Categoria y Region -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="categoria" class="block text-sm font-medium text-gray-700 mb-1">
                        Categoria <span class="text-red-500">*</span>
                    </label>
                    <select id="categoria"
                            name="categoria"
                            class="w-full text-sm border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">-- Seleccionar Categoria --</option>
                        <option value="Textileria" {{ old('categoria') == 'Textileria' ? 'selected' : '' }}>Textileria</option>
                        <option value="Ceramica" {{ old('categoria') == 'Ceramica' ? 'selected' : '' }}>Ceramica</option>
                        <option value="Alfareria" {{ old('categoria') == 'Alfareria' ? 'selected' : '' }}>Alfareria</option>
                        <option value="Escultura" {{ old('categoria') == 'Escultura' ? 'selected' : '' }}>Escultura y Retablos</option>
                        <option value="Joyeria" {{ old('categoria') == 'Joyeria' ? 'selected' : '' }}>Joyeria / Plateria</option>
                    </select>
                    @error('categoria')
                        <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="region" class="block text-sm font-medium text-gray-700 mb-1">
                        Region de Origen <span class="text-red-500">*</span>
                    </label>
                    <select id="region"
                            name="region"
                            class="w-full text-sm border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">-- Seleccionar Region --</option>
                        <option value="Huanuco" {{ old('region') == 'Huanuco' ? 'selected' : '' }}>Huanuco</option>
                        <option value="Cusco" {{ old('region') == 'Cusco' ? 'selected' : '' }}>Cusco</option>
                        <option value="Ayacucho" {{ old('region') == 'Ayacucho' ? 'selected' : '' }}>Ayacucho</option>
                        <option value="Puno" {{ old('region') == 'Puno' ? 'selected' : '' }}>Puno</option>
                        <option value="Junin" {{ old('region') == 'Junin' ? 'selected' : '' }}>Junin</option>
                    </select>
                    @error('region')
                        <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- Precio y Stock -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="precio" class="block text-sm font-medium text-gray-700 mb-1">
                        Precio Unitario (S/.) <span class="text-red-500">*</span>
                    </label>
                    <input type="number"
                           step="0.50"
                           id="precio"
                           name="precio"
                           value="{{ old('precio') }}"
                           class="w-full text-sm border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('precio') border-red-500 @enderror"
                           placeholder="Ejemplo: 120.00">
                    @error('precio')
                        <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="stock" class="block text-sm font-medium text-gray-700 mb-1">
                        Stock Disponible <span class="text-red-500">*</span>
                    </label>
                    <input type="number"
                           id="stock"
                           name="stock"
                           value="{{ old('stock') }}"
                           class="w-full text-sm border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('stock') border-red-500 @enderror"
                           placeholder="Ejemplo: 10">
                    @error('stock')
                        <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- Descripcion del proceso artesanal -->
            <div class="mb-6">
                <label for="descripcion" class="block text-sm font-medium text-gray-700 mb-1">
                    Descripcion y Materiales <span class="text-red-500">*</span>
                </label>
                <textarea id="descripcion"
                          name="descripcion"
                          rows="4"
                          class="w-full text-sm border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('descripcion') border-red-500 @enderror"
                          placeholder="Menciona las tecnicas empleadas, los materiales y el tiempo de elaboracion...">{{ old('descripcion') }}</textarea>
                @error('descripcion')
                    <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Botones de accion -->
            <div class="flex justify-end space-x-3">
                <a href="{{ route('artesano.dashboard') }}" class="btn-secondary-custom text-sm">
                    Cancelar
                </a>
                <button type="submit" class="btn-accent-custom text-sm">
                    Guardar y Publicar
                </button>
            </div>
        </form>
    </div>
</x-app-layout>

