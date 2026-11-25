<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-lg text-gray-800 leading-tight">
                Carrito de Compras (Modulo Cliente)
            </h2>
            <a href="{{ route('cliente.productos') }}" class="btn-secondary-custom text-xs">
                Seguir Viendo Catalogo
            </a>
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

    @if ($errors->any())
        <div class="mb-4 p-3 rounded bg-red-100 border border-red-300 text-red-700 text-xs">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white p-5 rounded border border-gray-200 shadow-sm">
            <div class="flex justify-between items-center mb-3">
                <h3 class="font-semibold text-sm" style="color: var(--color-primary);">Productos Seleccionados</h3>
                @if (! empty($carrito))
                    <form method="POST" action="{{ route('cliente.carrito.vaciar') }}">
                        @csrf
                        <button type="submit" class="btn-secondary-custom btn-sm-custom">Vaciar Carrito</button>
                    </form>
                @endif
            </div>

            @if (empty($carrito))
                <div class="text-center py-8 bg-gray-50 rounded border border-gray-200">
                    <p class="text-sm text-gray-600 mb-3">Tu carrito de compras esta vacio.</p>
                    <a href="{{ route('cliente.productos') }}" class="btn-primary-custom text-xs">Explorar Artesanias</a>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead>
                            <tr style="background-color: var(--color-primary); color: white;">
                                <th class="px-3 py-2 text-left">Artesania</th>
                                <th class="px-3 py-2 text-left">Precio</th>
                                <th class="px-3 py-2 text-left">Cantidad</th>
                                <th class="px-3 py-2 text-left">Subtotal</th>
                                <th class="px-3 py-2 text-center">Accion</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach ($carrito as $item)
                                <tr>
                                    <td class="px-3 py-2 font-medium text-gray-900">{{ $item['nombre'] }}</td>
                                    <td class="px-3 py-2 text-gray-600">S/. {{ number_format($item['precio'], 2) }}</td>
                                    <td class="px-3 py-2">
                                        <form method="POST" action="{{ route('cliente.carrito.actualizar', $item['producto_id']) }}" class="inline-flex items-center space-x-1">
                                            @csrf
                                            <input type="number" name="cantidad" value="{{ $item['cantidad'] }}" min="1" max="50" class="w-16 text-xs border-gray-300 rounded p-1">
                                            <button type="submit" class="btn-secondary-custom btn-sm-custom">Actualizar</button>
                                        </form>
                                    </td>
                                    <td class="px-3 py-2 font-semibold" style="color: var(--color-accent);">
                                        S/. {{ number_format($item['precio'] * $item['cantidad'], 2) }}
                                    </td>
                                    <td class="px-3 py-2 text-center">
                                        <form method="POST" action="{{ route('cliente.carrito.eliminar', $item['producto_id']) }}" class="inline">
                                            @csrf
                                            <button type="submit" class="btn-danger-custom btn-sm-custom">Quitar</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="bg-white p-5 rounded border border-gray-200 shadow-sm h-fit">
            <h3 class="font-semibold text-sm mb-3" style="color: var(--color-primary);">Resumen y Pago</h3>

            <div class="border-b border-gray-200 pb-3 mb-4 text-sm flex justify-between items-center">
                <span class="text-gray-600">Total a Pagar:</span>
                <span class="text-lg font-bold" style="color: var(--color-accent);">S/. {{ number_format($total, 2) }}</span>
            </div>

            <form method="POST" action="{{ route('cliente.carrito.confirmar') }}">
                @csrf

                <div class="mb-3">
                    <label for="direccion" class="block text-xs font-semibold text-gray-700 mb-1">Direccion de Envio</label>
                    <input type="text" id="direccion" name="direccion" value="{{ old('direccion') }}" class="w-full text-xs border-gray-300 rounded shadow-sm" placeholder="Ejemplo: Jr. Dos de Mayo 450, Huanuco">
                </div>

                <div class="mb-3">
                    <label for="metodo_pago" class="block text-xs font-semibold text-gray-700 mb-1">Metodo de Pago</label>
                    <select id="metodo_pago" name="metodo_pago" class="w-full text-xs border-gray-300 rounded shadow-sm">
                        <option value="Efectivo contra entrega" {{ old('metodo_pago') === 'Efectivo contra entrega' ? 'selected' : '' }}>Efectivo contra entrega</option>
                        <option value="Yape / Plin" {{ old('metodo_pago') === 'Yape / Plin' ? 'selected' : '' }}>Yape / Plin</option>
                        <option value="Tarjeta de credito/debito" {{ old('metodo_pago') === 'Tarjeta de credito/debito' ? 'selected' : '' }}>Tarjeta de credito/debito</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label for="notas" class="block text-xs font-semibold text-gray-700 mb-1">Notas Adicionales (Opcional)</label>
                    <textarea id="notas" name="notas" rows="2" class="w-full text-xs border-gray-300 rounded shadow-sm" placeholder="Referencia de domicilio o datos del pago">{{ old('notas') }}</textarea>
                </div>

                <button type="submit" class="w-full btn-primary-custom text-xs" {{ empty($carrito) ? 'disabled' : '' }}>
                    Confirmar Compra
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
