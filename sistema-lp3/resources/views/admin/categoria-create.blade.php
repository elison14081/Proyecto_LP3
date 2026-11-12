<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-xl leading-tight" style="color: var(--color-primary);">
                Registrar Nueva Categoria Artesanal
            </h2>
            <a href="{{ route('admin.dashboard') }}" class="text-sm underline text-gray-600 hover:text-gray-900">
                Volver al Panel
            </a>
        </div>
    </x-slot>

    <div class="max-w-3xl mx-auto bg-white p-6 rounded-lg border border-gray-200 shadow-sm">
        <div class="mb-6">
            <h3 class="font-bold text-base" style="color: var(--color-primary);">Formulario de Registro de Categoria</h3>
            <p class="text-xs text-gray-500">Permite registrar nuevas categorias para clasificar los productos del marketplace.</p>
        </div>

        <!-- Visualizacion de errores globales si existen -->
        @if ($errors->any())
            <div class="mb-4 p-3 rounded bg-red-100 border border-red-300 text-red-800 text-sm">
                <p class="font-bold">Por favor corrige los siguientes errores:</p>
                <ul class="list-disc list-inside text-xs mt-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.categoria.store') }}">
            @csrf

            <!-- Nombre de la categoria -->
            <div class="mb-4">
                <label for="nombre_categoria" class="block text-sm font-medium text-gray-700 mb-1">
                    Nombre de la Categoria <span class="text-red-500">*</span>
                </label>
                <input type="text"
                       id="nombre_categoria"
                       name="nombre_categoria"
                       value="{{ old('nombre_categoria') }}"
                       class="w-full text-sm border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('nombre_categoria') border-red-500 @enderror"
                       placeholder="Ejemplo: Textileria Tradicional">
                @error('nombre_categoria')
                    <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Codigo interno -->
            <div class="mb-4">
                <label for="codigo" class="block text-sm font-medium text-gray-700 mb-1">
                    Codigo de Clasificacion <span class="text-red-500">*</span>
                </label>
                <input type="text"
                       id="codigo"
                       name="codigo"
                       value="{{ old('codigo') }}"
                       class="w-full text-sm border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('codigo') border-red-500 @enderror"
                       placeholder="Ejemplo: CAT-TEX-01">
                @error('codigo')
                    <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Estado de la categoria -->
            <div class="mb-4">
                <label for="estado" class="block text-sm font-medium text-gray-700 mb-1">
                    Estado de Publicacion <span class="text-red-500">*</span>
                </label>
                <select id="estado"
                        name="estado"
                        class="w-full text-sm border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="activa" {{ old('estado') == 'activa' ? 'selected' : '' }}>Activa (visible en catalogo)</option>
                    <option value="inactiva" {{ old('estado') == 'inactiva' ? 'selected' : '' }}>Inactiva (en revision)</option>
                </select>
                @error('estado')
                    <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Descripcion -->
            <div class="mb-6">
                <label for="descripcion" class="block text-sm font-medium text-gray-700 mb-1">
                    Descripcion Detallada <span class="text-red-500">*</span>
                </label>
                <textarea id="descripcion"
                          name="descripcion"
                          rows="4"
                          class="w-full text-sm border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('descripcion') border-red-500 @enderror"
                          placeholder="Describe que tipo de articulos corresponden a esta categoria...">{{ old('descripcion') }}</textarea>
                @error('descripcion')
                    <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Botones de accion -->
            <div class="flex justify-end space-x-3">
                <a href="{{ route('admin.dashboard') }}" class="btn-secondary-custom text-sm">
                    Cancelar
                </a>
                <button type="submit" class="btn-primary-custom text-sm">
                    Guardar Categoria
                </button>
            </div>
        </form>
    </div>
</x-app-layout>

