<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-lg text-gray-800 leading-tight">
                Comprobante de Pedido {{ $pedido->codigo }}
            </h2>
            <div class="space-x-2">
                <button type="button" onclick="window.print()" class="btn-primary-custom text-xs">
                    Imprimir Comprobante
                </button>
                <a href="{{ route('cliente.pedidos.show', $pedido->id) }}" class="btn-secondary-custom text-xs">
                    Volver al Detalle
                </a>
            </div>
        </div>
    </x-slot>

    <div class="max-w-xl mx-auto bg-white p-6 rounded border border-gray-300 shadow-sm text-xs">
        <div class="border-b border-gray-300 pb-4 mb-4 flex justify-between items-start">
            <div>
                <h3 class="text-base font-bold text-gray-900">Marketplace de Productos Artesanales</h3>
                <p class="text-gray-600">Comprobante Electronico de Pedido</p>
                <p class="text-gray-500">Huanuco, Peru</p>
            </div>
            <div class="text-right">
                <p class="font-bold text-sm font-mono">{{ $pedido->codigo }}</p>
                <p class="text-gray-600">Fecha: {{ $pedido->created_at ? $pedido->created_at->format('d/m/Y H:i') : '-' }}</p>
                <p class="text-gray-700 font-semibold">Estado: {{ $pedido->estado }}</p>
            </div>
        </div>

        <div class="mb-4 space-y-1">
            <p><strong>Cliente:</strong> {{ $pedido->user ? $pedido->user->name : 'Cliente' }}</p>
            <p><strong>Correo:</strong> {{ $pedido->user ? $pedido->user->email : '-' }}</p>
            <p><strong>Direccion de Entrega:</strong> {{ $pedido->direccion_envio }}</p>
            <p><strong>Metodo de Pago:</strong> {{ $pedido->metodo_pago }}</p>
        </div>

        <table class="min-w-full border border-gray-300 mb-4">
            <thead>
                <tr class="bg-gray-100 border-b border-gray-300">
                    <th class="px-3 py-2 text-left">Descripcion</th>
                    <th class="px-3 py-2 text-center">Cant.</th>
                    <th class="px-3 py-2 text-right">P. Unit.</th>
                    <th class="px-3 py-2 text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="px-3 py-2">{{ $pedido->nombre_producto }}</td>
                    <td class="px-3 py-2 text-center">{{ $pedido->cantidad }}</td>
                    <td class="px-3 py-2 text-right">S/. {{ number_format($pedido->precio_unitario, 2) }}</td>
                    <td class="px-3 py-2 text-right font-semibold">S/. {{ number_format($pedido->total, 2) }}</td>
                </tr>
            </tbody>
        </table>

        <div class="flex justify-end border-t border-gray-200 pt-3">
            <div class="text-right">
                <p class="text-sm font-bold">Total Pagado: S/. {{ number_format($pedido->total, 2) }}</p>
            </div>
        </div>
    </div>
</x-app-layout>
