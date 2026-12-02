<nav x-data="{ open: false }" class="bg-white border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="font-bold text-base text-gray-800" style="color: var(--color-primary);">
                        Marketplace Artesanal
                    </a>
                </div>

                <div class="hidden space-x-5 sm:-my-px sm:ms-8 sm:flex items-center text-sm">
                    @auth
                        <a href="{{ route('dashboard') }}" class="px-3 py-2 rounded text-gray-700 hover:text-gray-900 {{ request()->routeIs('dashboard') ? 'font-bold' : '' }}">
                            Dashboard
                        </a>

                        @if (Auth::user()->role === 'admin')
                            <a href="{{ route('admin.productos') }}" class="px-3 py-2 rounded text-gray-700 hover:text-gray-900 {{ request()->routeIs('admin.productos*') ? 'font-bold' : '' }}">
                                Productos
                            </a>
                            <a href="{{ route('admin.pedidos') }}" class="px-3 py-2 rounded text-gray-700 hover:text-gray-900 {{ request()->routeIs('admin.pedidos*') ? 'font-bold' : '' }}">
                                Supervision Pedidos
                            </a>
                            <a href="{{ route('admin.usuarios') }}" class="px-3 py-2 rounded text-gray-700 hover:text-gray-900 {{ request()->routeIs('admin.usuarios') ? 'font-bold' : '' }}">
                                Usuarios
                            </a>
                            <a href="{{ route('admin.reportes') }}" class="px-3 py-2 rounded text-gray-700 hover:text-gray-900 {{ request()->routeIs('admin.reportes*') ? 'font-bold' : '' }}">
                                Reportes
                            </a>
                        @endif

                        @if (Auth::user()->role === 'cliente')
                            <a href="{{ route('cliente.productos') }}" class="px-3 py-2 rounded text-gray-700 hover:text-gray-900 {{ request()->routeIs('cliente.productos') ? 'font-bold' : '' }}">
                                Catalogo Artesanias
                            </a>
                            <a href="{{ route('cliente.carrito') }}" class="px-3 py-2 rounded text-gray-700 hover:text-gray-900 {{ request()->routeIs('cliente.carrito*') ? 'font-bold' : '' }}">
                                Carrito ({{ count(session('carrito', [])) }})
                            </a>
                            <a href="{{ route('cliente.pedidos') }}" class="px-3 py-2 rounded text-gray-700 hover:text-gray-900 {{ request()->routeIs('cliente.pedidos*') ? 'font-bold' : '' }}">
                                Mis Pedidos
                            </a>
                            <a href="{{ route('cliente.formulario') }}" class="px-3 py-2 rounded text-gray-700 hover:text-gray-900 {{ request()->routeIs('cliente.formulario') ? 'font-bold' : '' }}">
                                Nuevo Pedido
                            </a>
                        @endif
                    @endauth

                    @guest
                        <a href="{{ url('/') }}" class="px-3 py-2 rounded text-gray-700 hover:text-gray-900">
                            Inicio
                        </a>
                        <a href="{{ route('login') }}" class="px-3 py-2 rounded text-gray-700 hover:text-gray-900">
                            Iniciar Sesion
                        </a>
                        <a href="{{ route('register') }}" class="px-3 py-2 rounded text-white" style="background-color: var(--color-accent);">
                            Registrarse
                        </a>
                    @endguest
                </div>
            </div>

            @auth
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <span class="me-3 text-xs px-2 py-1 rounded bg-gray-100 text-gray-600 border border-gray-300">
                    Rol: {{ Auth::user()->role }}
                </span>

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-gray-300 text-sm rounded bg-white text-gray-700 hover:text-gray-900">
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            Perfil
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                Cerrar Sesion
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
            @endauth

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="p-2 rounded text-gray-400 hover:text-gray-500">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden border-t border-gray-200 p-2">
        @auth
            <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded text-sm text-gray-700">Dashboard</a>
            @if (Auth::user()->role === 'admin')
                <a href="{{ route('admin.productos') }}" class="block px-3 py-2 rounded text-sm text-gray-700">Productos</a>
                <a href="{{ route('admin.pedidos') }}" class="block px-3 py-2 rounded text-sm text-gray-700">Supervision Pedidos</a>
                <a href="{{ route('admin.usuarios') }}" class="block px-3 py-2 rounded text-sm text-gray-700">Usuarios</a>
                <a href="{{ route('admin.reportes') }}" class="block px-3 py-2 rounded text-sm text-gray-700">Reportes</a>
            @else
                <a href="{{ route('cliente.productos') }}" class="block px-3 py-2 rounded text-sm text-gray-700">Catalogo Artesanias</a>
                <a href="{{ route('cliente.carrito') }}" class="block px-3 py-2 rounded text-sm text-gray-700">Carrito</a>
                <a href="{{ route('cliente.pedidos') }}" class="block px-3 py-2 rounded text-sm text-gray-700">Mis Pedidos</a>
                <a href="{{ route('cliente.formulario') }}" class="block px-3 py-2 rounded text-sm text-gray-700">Nuevo Pedido</a>
            @endif
            <form method="POST" action="{{ route('logout') }}" class="mt-2 pt-2 border-t border-gray-200">
                @csrf
                <button type="submit" class="block w-full text-left px-3 py-2 rounded text-sm text-red-600">Cerrar Sesion</button>
            </form>
        @endauth
    </div>
</nav>
