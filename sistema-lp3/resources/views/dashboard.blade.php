<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-lg text-gray-800 leading-tight">
            Dashboard Principal
        </h2>
    </x-slot>

    <div class="bg-white p-6 rounded border border-gray-200 shadow-sm mb-6">
        <h3 class="text-base font-bold mb-1" style="color: var(--color-primary);">
            Bienvenido, {{ Auth::user()->name }}
        </h3>
        <p class="text-sm text-gray-600 mb-4">
            Has iniciado sesion como usuario con rol de: <strong>{{ Auth::user()->role }}</strong>.
        </p>

        @if (Auth::user()->role === 'admin')
            <div class="border-t border-gray-200 pt-4">
                <p class="text-sm font-semibold mb-2">Vistas disponibles para Administrador:</p>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('admin.productos') }}" class="btn-primary-custom text-sm">
                        Gestion de Productos
                    </a>
                    <a href="{{ route('admin.pedidos') }}" class="btn-secondary-custom text-sm">
                        Supervision de Pedidos
                    </a>
                    <a href="{{ route('admin.usuarios') }}" class="btn-secondary-custom text-sm">
                        Gestion de Usuarios
                    </a>
                    <a href="{{ route('admin.reportes') }}" class="btn-secondary-custom text-sm">
                        Reportes de Ventas
                    </a>
                </div>
            </div>
        @else
            <div class="border-t border-gray-200 pt-4">
                <p class="text-sm font-semibold mb-2">Vistas disponibles para Cliente:</p>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('cliente.productos') }}" class="btn-primary-custom text-sm">
                        Ver Catalogo de Artesanias
                    </a>
                    <a href="{{ route('cliente.carrito') }}" class="btn-secondary-custom text-sm">
                        Mi Carrito ({{ count(session('carrito', [])) }})
                    </a>
                    <a href="{{ route('cliente.pedidos') }}" class="btn-secondary-custom text-sm">
                        Mis Pedidos
                    </a>
                    <a href="{{ route('cliente.formulario') }}" class="btn-secondary-custom text-sm">
                        Solicitar Pedido Directo
                    </a>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
