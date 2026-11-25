<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-lg text-gray-800 leading-tight">
            Registrar Nuevo Pedido (Modulo Cliente)
        </h2>
    </x-slot>

    <div class="max-w-xl mx-auto bg-white p-6 rounded border border-gray-200 shadow-sm">
        <h3 class="font-semibold text-sm mb-1" style="color: var(--color-primary);">Formulario de Solicitud de Pedido</h3>
        <p class="text-xs text-gray-500 mb-4">Complete la informacion requerida para guardar el pedido en el sistema.</p>

        @if ($errors->any())
            <div class="mb-4 p-3 rounded bg-red-100 border border-red-300 text-red-700 text-xs">
                <p class="font-bold mb-1">Por favor corrija los siguientes errores:</p>
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('cliente.guardar') }}">
            @csrf

            <div class="mb-4">
                <label for="producto_id" class="block text-xs font-semibold text-gray-700 mb-1">
                    Seleccionar Producto del Catalogo (Opcional)
                </label>
                <select id="producto_id" name="producto_id" class="w-full text-sm border-gray-300 rounded shadow-sm">
                    <option value="">-- Seleccione una artesania o escriba abajo --</option>
                    @foreach ($productos as $prod)
                        <option value="{{ $prod->id }}" {{ (string) old('producto_id', request('producto_id')) === (string) $prod->id ? 'selected' : '' }}>
                            {{ $prod->nombre }} - S/. {{ number_format($prod->precio, 2) }} (Stock: {{ $prod->stock }})
                        </option>
                    @endforeach
                </select>
                <span class="text-xs text-gray-400">Si selecciona un producto de la lista, se tomara su precio y se descontara del stock.</span>
            </div>

            <div class="mb-4">
                <label for="producto" class="block text-xs font-semibold text-gray-700 mb-1">
                    O Escriba el Nombre de la Artesania
                </label>
                <input type="text" id="producto" name="producto" value="{{ old('producto') }}" placeholder="Ejemplo: Poncho de lana de oveja tradicional" class="w-full text-sm border-gray-300 rounded shadow-sm">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-4">
                <div>
                    <label for="cantidad" class="block text-xs font-semibold text-gray-700 mb-1">
                        Cantidad <span class="text-red-500">*</span>
                    </label>
                    <input type="number" id="cantidad" name="cantidad" value="{{ old('cantidad', 1) }}" min="1" max="50" class="w-full text-sm border-gray-300 rounded shadow-sm">
                </div>
                <div>
                    <label for="metodo_pago" class="block text-xs font-semibold text-gray-700 mb-1">
                        Metodo de Pago <span class="text-red-500">*</span>
                    </label>
                    <select id="metodo_pago" name="metodo_pago" class="w-full text-sm border-gray-300 rounded shadow-sm">
                        <option value="Efectivo contra entrega" {{ old('metodo_pago') === 'Efectivo contra entrega' ? 'selected' : '' }}>Efectivo contra entrega</option>
                        <option value="Yape / Plin" {{ old('metodo_pago') === 'Yape / Plin' ? 'selected' : '' }}>Yape / Plin</option>
                        <option value="Tarjeta de credito/debito" {{ old('metodo_pago') === 'Tarjeta de credito/debito' ? 'selected' : '' }}>Tarjeta de credito/debito</option>
                    </select>
                </div>
            </div>

            <div class="mb-4">
                <label for="direccion" class="block text-xs font-semibold text-gray-700 mb-1">
                    Direccion de Envio <span class="text-red-500">*</span>
                </label>
                <input type="text" id="direccion" name="direccion" value="{{ old('direccion') }}" placeholder="Ejemplo: Jr. General Prado 340, Huanuco" class="w-full text-sm border-gray-300 rounded shadow-sm">
            </div>

            <div class="mb-5">
                <label for="notas" class="block text-xs font-semibold text-gray-700 mb-1">
                    Indicaciones Adicionales (Opcional)
                </label>
                <textarea id="notas" name="notas" rows="2" placeholder="Color, talla o detalles especiales del pedido" class="w-full text-sm border-gray-300 rounded shadow-sm">{{ old('notas') }}</textarea>
            </div>

            <div class="flex justify-end space-x-2 pt-2 border-t border-gray-100">
                <a href="{{ route('cliente.pedidos') }}" class="btn-secondary-custom text-xs">
                    Cancelar
                </a>
                <button type="submit" class="btn-primary-custom text-xs">
                    Registrar y Guardar Pedido
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
