<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-lg text-gray-800 leading-tight">
                Reportes de Ventas e Inventario (Modulo Administrador)
            </h2>
            <div class="space-x-2">
                <a href="{{ route('admin.reportes.csv', request()->query()) }}" class="btn-primary-custom text-xs">
                    Exportar CSV
                </a>
                <button type="button" onclick="window.print()" class="btn-secondary-custom text-xs">
                    Imprimir
                </button>
            </div>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 mb-5">
        <div class="bg-white p-4 rounded border border-gray-200 shadow-sm">
            <span class="text-xs text-gray-500 block">Total de Pedidos</span>
            <span class="text-xl font-bold text-gray-900">{{ $totalPedidos }}</span>
        </div>
        <div class="bg-white p-4 rounded border border-gray-200 shadow-sm">
            <span class="text-xs text-gray-500 block">Pedidos Entregados</span>
            <span class="text-xl font-bold text-green-700">{{ $pedidosEntregados }}</span>
        </div>
        <div class="bg-white p-4 rounded border border-gray-200 shadow-sm">
            <span class="text-xs text-gray-500 block">Pedidos Pendientes</span>
            <span class="text-xl font-bold text-yellow-700">{{ $pedidosPendientes }}</span>
        </div>
        <div class="bg-white p-4 rounded border border-gray-200 shadow-sm">
            <span class="text-xs text-gray-500 block">Ingresos Validos</span>
            <span class="text-xl font-bold" style="color: var(--color-accent);">S/. {{ number_format($ingresosTotales, 2) }}</span>
        </div>
    </div>

    <div class="bg-white p-5 rounded border border-gray-200 shadow-sm mb-5">
        <h3 class="font-semibold text-sm mb-3" style="color: var(--color-primary);">Filtrar Reporte de Pedidos</h3>
        <form method="GET" action="{{ route('admin.reportes') }}" class="flex flex-wrap items-end gap-3 mb-4 pb-4 border-b border-gray-200">
            <div>
                <label for="estado" class="block text-xs font-semibold text-gray-700 mb-1">Estado</label>
                <select id="estado" name="estado" class="text-xs border-gray-300 rounded shadow-sm">
                    <option value="">Todos</option>
                    @foreach (['Pendiente', 'En camino', 'Entregado', 'Cancelado'] as $est)
                        <option value="{{ $est }}" {{ request('estado') === $est ? 'selected' : '' }}>{{ $est }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="desde" class="block text-xs font-semibold text-gray-700 mb-1">Desde</label>
                <input type="date" id="desde" name="desde" value="{{ request('desde') }}" class="text-xs border-gray-300 rounded shadow-sm">
            </div>
            <div>
                <label for="hasta" class="block text-xs font-semibold text-gray-700 mb-1">Hasta</label>
                <input type="date" id="hasta" name="hasta" value="{{ request('hasta') }}" class="text-xs border-gray-300 rounded shadow-sm">
            </div>
            <div class="space-x-2">
                <button type="submit" class="btn-primary-custom text-xs">Aplicar Filtro</button>
                <a href="{{ route('admin.reportes') }}" class="btn-secondary-custom text-xs">Limpiar</a>
            </div>
        </form>

        @if ($pedidos->isEmpty())
            <p class="text-xs text-gray-600 py-4 text-center">No existen pedidos con los filtros seleccionados.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-xs">
                    <thead>
                        <tr style="background-color: var(--color-primary); color: white;">
                            <th class="px-3 py-2 text-left">Codigo</th>
                            <th class="px-3 py-2 text-left">Cliente</th>
                            <th class="px-3 py-2 text-left">Producto</th>
                            <th class="px-3 py-2 text-left">Cant.</th>
                            <th class="px-3 py-2 text-left">Metodo Pago</th>
                            <th class="px-3 py-2 text-left">Estado</th>
                            <th class="px-3 py-2 text-left">Total</th>
                            <th class="px-3 py-2 text-left">Fecha</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach ($pedidos as $p)
                            <tr>
                                <td class="px-3 py-2 font-mono font-semibold">{{ $p->codigo }}</td>
                                <td class="px-3 py-2">{{ $p->user ? $p->user->name : 'Cliente' }}</td>
                                <td class="px-3 py-2">{{ $p->nombre_producto }}</td>
                                <td class="px-3 py-2">{{ $p->cantidad }}</td>
                                <td class="px-3 py-2">{{ $p->metodo_pago }}</td>
                                <td class="px-3 py-2">{{ $p->estado }}</td>
                                <td class="px-3 py-2 font-semibold">S/. {{ number_format($p->total, 2) }}</td>
                                <td class="px-3 py-2">{{ $p->created_at ? $p->created_at->format('d/m/Y') : '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="bg-white p-5 rounded border border-gray-200 shadow-sm">
        <h3 class="font-semibold text-sm mb-2" style="color: var(--color-primary);">Productos con Stock Bajo (10 unidades o menos)</h3>
        @if ($productosStockBajo->isEmpty())
            <p class="text-xs text-gray-600">Todos los productos cuentan con stock suficiente.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-xs">
                    <thead>
                        <tr class="bg-gray-100 text-gray-700">
                            <th class="px-3 py-2 text-left">Producto</th>
                            <th class="px-3 py-2 text-left">Categoria</th>
                            <th class="px-3 py-2 text-left">Stock Actual</th>
                            <th class="px-3 py-2 text-right">Accion</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach ($productosStockBajo as $item)
                            <tr>
                                <td class="px-3 py-2 font-medium">{{ $item->nombre }}</td>
                                <td class="px-3 py-2">{{ $item->categoria }}</td>
                                <td class="px-3 py-2 font-bold text-red-700">{{ $item->stock }} und.</td>
                                <td class="px-3 py-2 text-right">
                                    <a href="{{ route('admin.productos.editar', $item->id) }}" class="btn-secondary-custom btn-sm-custom">Reponer</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-app-layout>
