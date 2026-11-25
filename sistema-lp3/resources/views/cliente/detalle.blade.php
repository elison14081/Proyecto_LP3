<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-lg text-gray-800 leading-tight">
                Detalle del Pedido {{ $pedido->codigo }}
            </h2>
            <a href="{{ route('cliente.pedidos') }}" class="btn-secondary-custom text-xs">
                Volver al Listado
            </a>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto bg-white p-6 rounded border border-gray-200 shadow-sm">
        <div class="flex justify-between items-center pb-3 border-b border-gray-200 mb-4">
            <div>
                <span class="text-xs text-gray-500 uppercase">Codigo de Pedido</span>
                <p class="font-bold text-base text-gray-900 font-mono">{{ $pedido->codigo }}</p>
            </div>
            <div>
                <span class="px-2.5 py-1 text-xs rounded border {{ $pedido->estado === 'Entregado' ? 'bg-green-100 text-green-800 border-green-300' : ($pedido->estado === 'Cancelado' ? 'bg-red-100 text-red-800 border-red-300' : 'bg-yellow-100 text-yellow-800 border-yellow-300') }}">
                    {{ $pedido->estado }}
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs mb-5">
            <div class="bg-gray-50 p-3 rounded border border-gray-100">
                <span class="text-gray-500 block mb-0.5">Producto Solicitado</span>
                <span class="font-semibold text-gray-900 text-sm">{{ $pedido->nombre_producto }}</span>
            </div>
            <div class="bg-gray-50 p-3 rounded border border-gray-100">
                <span class="text-gray-500 block mb-0.5">Cantidad</span>
                <span class="font-semibold text-gray-900 text-sm">{{ $pedido->cantidad }} unidades</span>
            </div>
            <div class="bg-gray-50 p-3 rounded border border-gray-100">
                <span class="text-gray-500 block mb-0.5">Precio Unitario</span>
                <span class="font-semibold text-gray-900 text-sm">S/. {{ number_format($pedido->precio_unitario, 2) }}</span>
            </div>
            <div class="bg-gray-50 p-3 rounded border border-gray-100">
                <span class="text-gray-500 block mb-0.5">Total a Pagar</span>
                <span class="font-bold text-sm" style="color: var(--color-accent);">S/. {{ number_format($pedido->total, 2) }}</span>
            </div>
            <div class="bg-gray-50 p-3 rounded border border-gray-100 sm:col-span-2">
                <span class="text-gray-500 block mb-0.5">Metodo de Pago</span>
                <span class="font-semibold text-gray-900 text-sm">{{ $pedido->metodo_pago }}</span>
            </div>
        </div>

        <div class="text-xs space-y-3 mb-5 border-t border-gray-100 pt-4">
            <div>
                <span class="font-semibold text-gray-700 block mb-1">Direccion de Envio:</span>
                <p class="text-gray-600 bg-gray-50 p-2 rounded border border-gray-100">{{ $pedido->direccion_envio }}</p>
            </div>
            @if ($pedido->notas)
                <div>
                    <span class="font-semibold text-gray-700 block mb-1">Indicaciones Adicionales:</span>
                    <p class="text-gray-600 bg-gray-50 p-2 rounded border border-gray-100">{{ $pedido->notas }}</p>
                </div>
            @endif
            <div class="flex justify-between text-gray-400 pt-2 border-t border-gray-100 text-xs">
                <span>Registrado: {{ $pedido->created_at ? $pedido->created_at->format('d/m/Y H:i') : '-' }}</span>
                <span>Actualizado: {{ $pedido->updated_at ? $pedido->updated_at->format('d/m/Y H:i') : '-' }}</span>
            </div>
        </div>

        <div class="flex justify-between items-center pt-3 border-t border-gray-200">
            <div class="space-x-2">
                <a href="{{ route('cliente.pedidos') }}" class="btn-secondary-custom text-xs">
                    Volver a Mis Pedidos
                </a>
                <a href="{{ route('cliente.pedidos.comprobante', $pedido->id) }}" class="btn-primary-custom text-xs">
                    Ver Comprobante
                </a>
            </div>

            @if ($pedido->estado === 'Pendiente')
                <form method="POST" action="{{ route('cliente.pedidos.cancelar', $pedido->id) }}" onsubmit="return confirm('Desea cancelar este pedido?');">
                    @csrf
                    <button type="submit" class="btn-danger-custom">
                        Cancelar Pedido
                    </button>
                </form>
            @endif
        </div>
    </div>
</x-app-layout>

