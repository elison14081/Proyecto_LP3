<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-xl leading-tight" style="color: var(--color-primary);">
                Gestion de Usuarios Registrados
            </h2>
            <span class="text-xs px-2.5 py-1 rounded text-white" style="background-color: var(--color-secondary);">
                Datos estaticos (Hito 1)
            </span>
        </div>
    </x-slot>

    <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden p-6">
        <div class="flex justify-between items-center mb-4">
            <div>
                <h3 class="font-bold text-base" style="color: var(--color-primary);">Listado de Usuarios del Sistema</h3>
                <p class="text-xs text-gray-500">Muestra los usuarios registrados como ejemplo estatico desde el controlador.</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="text-sm underline text-gray-600 hover:text-gray-900">
                Volver al Panel
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead>
                    <tr style="background-color: var(--color-primary); color: #ffffff;">
                        <th class="px-4 py-2.5 text-left font-medium">ID</th>
                        <th class="px-4 py-2.5 text-left font-medium">Nombre Completo</th>
                        <th class="px-4 py-2.5 text-left font-medium">Correo Electronico</th>
                        <th class="px-4 py-2.5 text-left font-medium">Rol</th>
                        <th class="px-4 py-2.5 text-left font-medium">Fecha Registro</th>
                        <th class="px-4 py-2.5 text-left font-medium">Estado</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    @forelse ($usuarios as $usuario)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-2.5 font-mono text-xs text-gray-600">{{ $usuario['id'] }}</td>
                            <td class="px-4 py-2.5 font-medium text-gray-800">{{ $usuario['nombre'] }}</td>
                            <td class="px-4 py-2.5 text-gray-600">{{ $usuario['email'] }}</td>
                            <td class="px-4 py-2.5">
                                <span class="px-2 py-0.5 text-xs rounded text-white" style="background-color: var(--color-secondary);">
                                    {{ $usuario['rol'] }}
                                </span>
                            </td>
                            <td class="px-4 py-2.5 text-gray-500">{{ $usuario['fecha_registro'] }}</td>
                            <td class="px-4 py-2.5">
                                @if ($usuario['estado'] === 'Activo')
                                    <span class="px-2 py-0.5 text-xs rounded bg-green-100 text-green-800 font-medium">Activo</span>
                                @elseif ($usuario['estado'] === 'Pendiente')
                                    <span class="px-2 py-0.5 text-xs rounded bg-yellow-100 text-yellow-800 font-medium">Pendiente</span>
                                @else
                                    <span class="px-2 py-0.5 text-xs rounded bg-gray-100 text-gray-600 font-medium">Inactivo</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-4 text-center text-gray-500">No hay usuarios registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>

