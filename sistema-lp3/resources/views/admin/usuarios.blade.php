<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-lg text-gray-800 leading-tight">
                Gestion de Usuarios (Modulo Administrador)
            </h2>
            <a href="{{ route('admin.pedidos') }}" class="btn-primary-custom text-xs">
                Gestionar Pedidos
            </a>
        </div>
    </x-slot>

    <div class="bg-white p-5 rounded border border-gray-200 shadow-sm">
        <h3 class="font-semibold text-sm mb-1" style="color: var(--color-primary);">Usuarios Registrados en el Sistema</h3>
        <p class="text-xs text-gray-500 mb-4">Registros cargados en tiempo real desde la base de datos.</p>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead>
                    <tr style="background-color: var(--color-primary); color: white;">
                        <th class="px-4 py-2 text-left">ID</th>
                        <th class="px-4 py-2 text-left">Nombre</th>
                        <th class="px-4 py-2 text-left">Correo Electronico</th>
                        <th class="px-4 py-2 text-left">Rol Asignado</th>
                        <th class="px-4 py-2 text-left">Pedidos</th>
                        <th class="px-4 py-2 text-left">Fecha de Registro</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach ($usuarios as $u)
                        <tr>
                            <td class="px-4 py-2 font-mono text-xs">{{ $u->id }}</td>
                            <td class="px-4 py-2 font-medium text-gray-900">{{ $u->name }}</td>
                            <td class="px-4 py-2 text-gray-600">{{ $u->email }}</td>
                            <td class="px-4 py-2">
                                <span class="px-2 py-0.5 text-xs rounded border {{ $u->role === 'admin' ? 'bg-purple-100 text-purple-800 border-purple-300' : 'bg-blue-100 text-blue-800 border-blue-300' }}">
                                    {{ $u->role }}
                                </span>
                            </td>
                            <td class="px-4 py-2 text-xs text-gray-700">{{ $u->pedidos_count }}</td>
                            <td class="px-4 py-2 text-xs text-gray-500">
                                {{ $u->created_at ? $u->created_at->format('d/m/Y') : 'Inicial' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
