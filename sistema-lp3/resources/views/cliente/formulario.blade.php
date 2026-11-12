<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-lg text-gray-800 leading-tight">
            Formulario de Pedido (Modulo Cliente)
        </h2>
    </x-slot>

    <div class="max-w-xl mx-auto bg-white p-5 rounded border border-gray-200 shadow-sm">
        <h3 class="font-semibold text-sm mb-2" style="color: var(--color-primary);">Solicitud de Pedido</h3>
        <p class="text-xs text-gray-500 mb-4">Formulario con validacion y directiva CSRF (sin guardar en base de datos).</p>

        @if ($errors->any())
            <div class="mb-4 p-3 rounded bg-red-100 border border-red-300 text-red-700 text-xs">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('cliente.guardar') }}">
            @csrf

            <div class="mb-3">
                <label for="producto" class="block text-xs font-semibold text-gray-700 mb-1">Producto o Artesania</label>
                <input type="text" id="producto" name="producto" value="{{ old('producto') }}" placeholder="Ejemplo: Poncho de lana" class="w-full text-sm border-gray-300 rounded shadow-sm">
            </div>

            <div class="mb-3">
                <label for="cantidad" class="block text-xs font-semibold text-gray-700 mb-1">Cantidad</label>
                <input type="number" id="cantidad" name="cantidad" value="{{ old('cantidad', 1) }}" min="1" class="w-full text-sm border-gray-300 rounded shadow-sm">
            </div>

            <div class="mb-4">
                <label for="direccion" class="block text-xs font-semibold text-gray-700 mb-1">Direccion de Envio</label>
                <input type="text" id="direccion" name="direccion" value="{{ old('direccion') }}" placeholder="Ejemplo: Jr. Dos de Mayo 450" class="w-full text-sm border-gray-300 rounded shadow-sm">
            </div>

            <div class="flex justify-end space-x-2">
                <a href="{{ route('cliente.pedidos') }}" class="btn-secondary-custom text-xs">Cancelar</a>
                <button type="submit" class="btn-primary-custom text-xs">Validar y Enviar</button>
            </div>
        </form>
    </div>
</x-app-layout>

