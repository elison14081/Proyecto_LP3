<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-lg text-gray-800 leading-tight">
            Tabla de Pedidos (Modulo Cliente)
        </h2>
    </x-slot>

    <div class="bg-white p-5 rounded border border-gray-200 shadow-sm">
        <h3 class="font-semibold text-sm mb-2" style="color: var(--color-primary);">Historial de Pedidos de Ejemplo</h3>
        <p class="text-xs text-gray-500 mb-4">Datos estaticos cargados desde el controlador para el Hito 1.</p>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead>
                    <tr style="background-color: var(--color-primary); color: white;">
                        <th class="px-4 py-2 text-left">Codigo</th>
                        <th class="px-4 py-2 text-left">Producto</th>
                        <th class="px-4 py-2 text-left">Cantidad</th>
                        <th class="px-4 py-2 text-left">Total</th>
                        <th class="px-4 py-2 text-left">Estado</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach ($pedidos as $p)
                        <tr>
                            <td class="px-4 py-2 font-mono text-xs">{{ $p['codigo'] }}</td>
                            <td class="px-4 py-2">{{ $p['producto'] }}</td>
                            <td class="px-4 py-2">{{ $p['cantidad'] }}</td>
                            <td class="px-4 py-2">{{ $p['precio'] }}</td>
                            <td class="px-4 py-2">
                                <span class="px-2 py-0.5 text-xs rounded bg-gray-100 text-gray-700 border">
                                    {{ $p['estado'] }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
