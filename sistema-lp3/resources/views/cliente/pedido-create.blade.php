<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-xl leading-tight" style="color: var(--color-primary);">
                Realizar Pedido Personalizado
            </h2>
            <a href="{{ route('cliente.dashboard') }}" class="text-sm underline text-gray-600 hover:text-gray-900">
                Volver al Panel
            </a>
        </div>
    </x-slot>

    <div class="max-w-3xl mx-auto bg-white p-6 rounded-lg border border-gray-200 shadow-sm">
        <div class="mb-6">
            <h3 class="font-bold text-base" style="color: var(--color-primary);">Formulario de Solicitud de Pedido</h3>
            <p class="text-xs text-gray-500">Completa la informacion para solicitar una pieza artesanal a medida o encargar un producto.</p>
        </div>

        <!-- Errores de validacion -->
        @if ($errors->any())
            <div class="mb-4 p-3 rounded bg-red-100 border border-red-300 text-red-800 text-sm">
                <p class="font-bold">Corrige los siguientes campos antes de continuar:</p>
                <ul class="list-disc list-inside text-xs mt-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('cliente.pedido.store') }}">
            @csrf

            <!-- Seleccion de Producto o Tipo de Artesania -->
            <div class="mb-4">
                <label for="producto_seleccionado" class="block text-sm font-medium text-gray-700 mb-1">
                    Artesania a Solicitar <span class="text-red-500">*</span>
                </label>
                <select id="producto_seleccionado"
                        name="producto_seleccionado"
                        class="w-full text-sm border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">-- Elige un articulo artesanal --</option>
                    <option value="Poncho de Alpaca" {{ old('producto_seleccionado') == 'Poncho de Alpaca' ? 'selected' : '' }}>Poncho Andino de Alpaca - Taller Cusco</option>
                    <option value="Torito de Pucara" {{ old('producto_seleccionado') == 'Torito de Pucara' ? 'selected' : '' }}>Torito de Pucara Esmaltado - Taller Puno</option>
                    <option value="Retablo Tradicional" {{ old('producto_seleccionado') == 'Retablo Tradicional' ? 'selected' : '' }}>Retablo Ayacuchano Tradicional - Taller Ayacucho</option>
                    <option value="Manta Telar Huanuco" {{ old('producto_seleccionado') == 'Manta Telar Huanuco' ? 'selected' : '' }}>Manta Telar a Mano - Taller Huanuco</option>
                </select>
                @error('producto_seleccionado')
                    <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Cantidad y Metodo de Pago -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="cantidad" class="block text-sm font-medium text-gray-700 mb-1">
                        Cantidad de Unidades <span class="text-red-500">*</span>
                    </label>
                    <input type="number"
                           id="cantidad"
                           name="cantidad"
                           value="{{ old('cantidad', 1) }}"
                           min="1"
                           max="20"
                           class="w-full text-sm border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('cantidad') border-red-500 @enderror">
                    @error('cantidad')
                        <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="metodo_pago" class="block text-sm font-medium text-gray-700 mb-1">
                        Metodo de Pago Preferido <span class="text-red-500">*</span>
                    </label>
                    <select id="metodo_pago"
                            name="metodo_pago"
                            class="w-full text-sm border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="Yape / Plin" {{ old('metodo_pago') == 'Yape / Plin' ? 'selected' : '' }}>Billetera Digital (Yape / Plin)</option>
                        <option value="Transferencia BCP/BBVA" {{ old('metodo_pago') == 'Transferencia BCP/BBVA' ? 'selected' : '' }}>Transferencia Bancaria Directa</option>
                        <option value="Pago contra entrega" {{ old('metodo_pago') == 'Pago contra entrega' ? 'selected' : '' }}>Pago contra entrega (local)</option>
                    </select>
                    @error('metodo_pago')
                        <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- Direccion y Ciudad de Entrega -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="direccion_entrega" class="block text-sm font-medium text-gray-700 mb-1">
                        Direccion de Envio <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                           id="direccion_entrega"
                           name="direccion_entrega"
                           value="{{ old('direccion_entrega') }}"
                           class="w-full text-sm border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('direccion_entrega') border-red-500 @enderror"
                           placeholder="Jr. Dos de Mayo 450">
                    @error('direccion_entrega')
                        <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="ciudad" class="block text-sm font-medium text-gray-700 mb-1">
                        Ciudad / Departamento <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                           id="ciudad"
                           name="ciudad"
                           value="{{ old('ciudad') }}"
                           class="w-full text-sm border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('ciudad') border-red-500 @enderror"
                           placeholder="Huanuco">
                    @error('ciudad')
                        <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- Instrucciones para el artesano -->
            <div class="mb-6">
                <label for="instrucciones_especiales" class="block text-sm font-medium text-gray-700 mb-1">
                    Instrucciones Especiales o Personalizacion (opcional)
                </label>
                <textarea id="instrucciones_especiales"
                          name="instrucciones_especiales"
                          rows="3"
                          class="w-full text-sm border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                          placeholder="Indica si deseas colores especificos, medidas particulares o dedicatorias grabadas...">{{ old('instrucciones_especiales') }}</textarea>
            </div>

            <!-- Botones de accion -->
            <div class="flex justify-end space-x-3">
                <a href="{{ route('cliente.dashboard') }}" class="btn-secondary-custom text-sm">
                    Cancelar
                </a>
                <button type="submit" class="btn-accent-custom text-sm">
                    Confirmar Pedido
                </button>
            </div>
        </form>
    </div>
</x-app-layout>

