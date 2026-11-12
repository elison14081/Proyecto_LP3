<nav x-data="{ open: false }" class="bg-white border-b border-gray-200" style="border-bottom: 2px solid var(--color-primary);">
    <!-- Menu principal de navegacion -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Titulo del Sistema -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="font-bold text-lg" style="color: var(--color-primary);">
                        Marketplace Artesanal
                    </a>
                </div>

                <!-- Enlaces de navegacion diferenciados por estado y rol -->
                <div class="hidden space-x-6 sm:-my-px sm:ms-8 sm:flex items-center text-sm font-medium">
                    @auth
                        <!-- Dashboard comun para usuarios autenticados -->
                        <a href="{{ route('dashboard') }}"
                           class="px-3 py-2 rounded-md {{ request()->routeIs('dashboard') ? 'text-white' : 'text-gray-700 hover:text-gray-900' }}"
                           style="{{ request()->routeIs('dashboard') ? 'background-color: var(--color-primary);' : '' }}">
                            Dashboard
                        </a>

                        <!-- Opciones exclusivas para Administrador -->
                        @if (Auth::user()->isAdmin())
                            <a href="{{ route('admin.usuarios') }}"
                               class="px-3 py-2 rounded-md {{ request()->routeIs('admin.usuarios') ? 'text-white' : 'text-gray-700 hover:text-gray-900' }}"
                               style="{{ request()->routeIs('admin.usuarios') ? 'background-color: var(--color-primary);' : '' }}">
                                Usuarios
                            </a>
                            <a href="{{ route('admin.categoria.create') }}"
                               class="px-3 py-2 rounded-md {{ request()->routeIs('admin.categoria.create') ? 'text-white' : 'text-gray-700 hover:text-gray-900' }}"
                               style="{{ request()->routeIs('admin.categoria.create') ? 'background-color: var(--color-primary);' : '' }}">
                                Nueva Categoria
                            </a>
                        @endif

                        <!-- Opciones exclusivas para Artesano -->
                        @if (Auth::user()->isArtesano())
                            <a href="{{ route('artesano.productos') }}"
                               class="px-3 py-2 rounded-md {{ request()->routeIs('artesano.productos') ? 'text-white' : 'text-gray-700 hover:text-gray-900' }}"
                               style="{{ request()->routeIs('artesano.productos') ? 'background-color: var(--color-primary);' : '' }}">
                                Mis Productos
                            </a>
                            <a href="{{ route('artesano.producto.create') }}"
                               class="px-3 py-2 rounded-md {{ request()->routeIs('artesano.producto.create') ? 'text-white' : 'text-gray-700 hover:text-gray-900' }}"
                               style="{{ request()->routeIs('artesano.producto.create') ? 'background-color: var(--color-primary);' : '' }}">
                                Publicar Producto
                            </a>
                        @endif

                        <!-- Opciones exclusivas para Cliente -->
                        @if (Auth::user()->isCliente())
                            <a href="{{ route('cliente.pedidos') }}"
                               class="px-3 py-2 rounded-md {{ request()->routeIs('cliente.pedidos') ? 'text-white' : 'text-gray-700 hover:text-gray-900' }}"
                               style="{{ request()->routeIs('cliente.pedidos') ? 'background-color: var(--color-primary);' : '' }}">
                                Mis Pedidos
                            </a>
                            <a href="{{ route('cliente.pedido.create') }}"
                               class="px-3 py-2 rounded-md {{ request()->routeIs('cliente.pedido.create') ? 'text-white' : 'text-gray-700 hover:text-gray-900' }}"
                               style="{{ request()->routeIs('cliente.pedido.create') ? 'background-color: var(--color-primary);' : '' }}">
                                Nuevo Pedido
                            </a>
                        @endif
                    @endauth

                    @guest
                        <a href="{{ url('/') }}" class="px-3 py-2 rounded-md text-gray-700 hover:text-gray-900">
                            Inicio
                        </a>
                        <a href="{{ route('login') }}" class="px-3 py-2 rounded-md text-gray-700 hover:text-gray-900">
                            Iniciar Sesion
                        </a>
                        <a href="{{ route('register') }}" class="px-3 py-2 rounded-md text-white" style="background-color: var(--color-accent);">
                            Registrarse
                        </a>
                    @endguest
                </div>
            </div>

            <!-- Area de usuario autenticado / Cerrar sesion -->
            @auth
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <!-- Indicador de rol -->
                <span class="me-3 px-2 py-1 text-xs font-semibold rounded text-white"
                      style="background-color: var(--color-secondary);">
                    Rol: {{ ucfirst(Auth::user()->role) }}
                </span>

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-gray-300 text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:text-gray-900 focus:outline-none transition">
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
                            Mi Perfil
                        </x-dropdown-link>

                        <!-- Cerrar sesion -->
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

            <!-- Boton de menu movil -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Menu responsive movil -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-gray-50 border-t border-gray-200">
        @auth
            <div class="pt-2 pb-3 space-y-1">
                <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                    Dashboard
                </x-responsive-nav-link>

                @if (Auth::user()->isAdmin())
                    <x-responsive-nav-link :href="route('admin.usuarios')" :active="request()->routeIs('admin.usuarios')">
                        Usuarios
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.categoria.create')" :active="request()->routeIs('admin.categoria.create')">
                        Nueva Categoria
                    </x-responsive-nav-link>
                @endif

                @if (Auth::user()->isArtesano())
                    <x-responsive-nav-link :href="route('artesano.productos')" :active="request()->routeIs('artesano.productos')">
                        Mis Productos
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('artesano.producto.create')" :active="request()->routeIs('artesano.producto.create')">
                        Publicar Producto
                    </x-responsive-nav-link>
                @endif

                @if (Auth::user()->isCliente())
                    <x-responsive-nav-link :href="route('cliente.pedidos')" :active="request()->routeIs('cliente.pedidos')">
                        Mis Pedidos
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('cliente.pedido.create')" :active="request()->routeIs('cliente.pedido.create')">
                        Nuevo Pedido
                    </x-responsive-nav-link>
                @endif
            </div>

            <div class="pt-4 pb-2 border-t border-gray-200">
                <div class="px-4">
                    <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }} (Rol: {{ Auth::user()->role }})</div>
                </div>

                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('profile.edit')">
                        Mi Perfil
                    </x-responsive-nav-link>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-responsive-nav-link :href="route('logout')"
                                onclick="event.preventDefault();
                                            this.closest('form').submit();">
                            Cerrar Sesion
                        </x-responsive-nav-link>
                    </form>
                </div>
            </div>
        @endauth

        @guest
            <div class="pt-2 pb-3 space-y-1">
                <x-responsive-nav-link :href="url('/')">
                    Inicio
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('login')">
                    Iniciar Sesion
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('register')">
                    Registrarse
                </x-responsive-nav-link>
            </div>
        @endguest
    </div>
</nav>
