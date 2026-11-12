# Matriz de Navegacion del Sistema

Proyecto: Marketplace de Productos Artesanales
Curso: Lenguaje de Programacion III
Docente: Mg. Omar Sulca Correa
Semestre: 2026-II

---

## 1. Descripcion General de la Navegacion

El sistema cuenta con cuatro niveles de acceso diferenciados:
1. **Invitado (Guest):** Usuarios no autenticados que acceden al portal publico y a las vistas de autenticacion (login y registro).
2. **Administrador (Admin):** Usuario encargado de la supervision general del sistema, auditoria de usuarios y registro de categorias.
3. **Artesano (Productor):** Usuario vendedor que gestiona su propio inventario y catalogo de artesanias.
4. **Cliente (Comprador):** Usuario interesado en adquirir productos artesanales y realizar seguimiento de sus pedidos.

La proteccion de rutas se realiza a traves de los middlewares `auth` (proporcionado por Laravel) y `role` (`App\Http\Middleware\CheckRole`). Si un invitado solicita una ruta privada, es redirigido inmediatamente a `/login`. Si un usuario autenticado solicita una ruta que pertenece a otro rol, el sistema aborta la peticion con un error HTTP `403 Forbidden`.

---

## 2. Matriz de Rutas y Accesos por Rol

| Metodo | URL | Nombre de Ruta | Controlador / Accion | Roles Permitidos | Tipo de Vista | Comportamiento No Autorizado |
|---|---|---|---|---|---|---|
| `GET` | `/` | `home` | Closure (welcome) | Todos (Invitado, Admin, Artesano, Cliente) | Bienvenida | Acceso libre publico. |
| `GET` | `/login` | `login` | `AuthenticatedSessionController@create` | Invitado | Autenticacion | Si esta autenticado redirige a `/dashboard`. |
| `POST` | `/login` | - | `AuthenticatedSessionController@store` | Invitado | Accion | Valida credenciales e inicia sesion. |
| `GET` | `/register` | `register` | `RegisteredUserController@create` | Invitado | Registro | Si esta autenticado redirige a `/dashboard`. |
| `POST` | `/register` | - | `RegisteredUserController@store` | Invitado | Accion | Crea usuario con rol seleccionado. |
| `POST` | `/logout` | `logout` | `AuthenticatedSessionController@destroy` | Autenticado (Todos) | Accion | Cierra sesion y redirige a `/`. |
| `GET` | `/dashboard` | `dashboard` | Closure (dashboard) | Admin, Artesano, Cliente | Dashboard Comun | Si es invitado, redirige a `/login`. |
| `GET` | `/profile` | `profile.edit` | `ProfileController@edit` | Admin, Artesano, Cliente | Formulario Perfil | Si es invitado, redirige a `/login`. |
| `GET` | `/admin/dashboard` | `admin.dashboard` | `AdminController@dashboard` | Solo Administrador | Dashboard Modulo | Si invitado: `/login`. Si otro rol: `403`. |
| `GET` | `/admin/usuarios` | `admin.usuarios` | `AdminController@usuarios` | Solo Administrador | Tabla (Estadisticas y Usuarios) | Si invitado: `/login`. Si otro rol: `403`. |
| `GET` | `/admin/categorias/crear` | `admin.categoria.create` | `AdminController@createCategoria` | Solo Administrador | Formulario (Nueva Categoria) | Si invitado: `/login`. Si otro rol: `403`. |
| `POST` | `/admin/categorias` | `admin.categoria.store` | `AdminController@storeCategoria` | Solo Administrador | Accion (Validacion) | Si invitado: `/login`. Si otro rol: `403`. |
| `GET` | `/artesano/dashboard` | `artesano.dashboard` | `ArtesanoController@dashboard` | Solo Artesano | Dashboard Modulo | Si invitado: `/login`. Si otro rol: `403`. |
| `GET` | `/artesano/productos` | `artesano.productos` | `ArtesanoController@productos` | Solo Artesano | Tabla (Inventario Artesanal) | Si invitado: `/login`. Si otro rol: `403`. |
| `GET` | `/artesano/productos/crear` | `artesano.producto.create` | `ArtesanoController@createProducto` | Solo Artesano | Formulario (Publicar Producto) | Si invitado: `/login`. Si otro rol: `403`. |
| `POST` | `/artesano/productos` | `artesano.producto.store` | `ArtesanoController@storeProducto` | Solo Artesano | Accion (Validacion) | Si invitado: `/login`. Si otro rol: `403`. |
| `GET` | `/cliente/dashboard` | `cliente.dashboard` | `ClienteController@dashboard` | Solo Cliente | Dashboard Modulo | Si invitado: `/login`. Si otro rol: `403`. |
| `GET` | `/cliente/pedidos` | `cliente.pedidos` | `ClienteController@pedidos` | Solo Cliente | Tabla (Historial de Pedidos) | Si invitado: `/login`. Si otro rol: `403`. |
| `GET` | `/cliente/pedidos/crear` | `cliente.pedido.create` | `ClienteController@createPedido` | Solo Cliente | Formulario (Solicitud Pedido) | Si invitado: `/login`. Si otro rol: `403`. |
| `POST` | `/cliente/pedidos` | `cliente.pedido.store` | `ClienteController@storePedido` | Solo Cliente | Accion (Validacion) | Si invitado: `/login`. Si otro rol: `403`. |

---

## 3. Resumen de Cumplimiento del Alcance

* **Vistas con Formularios:**
  * Administrador: Registro de nueva categoria (`/admin/categorias/crear`).
  * Artesano: Publicacion de pieza artesanal (`/artesano/productos/crear`).
  * Cliente: Solicitud de pedido personalizado (`/cliente/pedidos/crear`).
* **Vistas con Tablas:**
  * Administrador: Listado de usuarios del sistema (`/admin/usuarios`).
  * Artesano: Catalogo de productos en stock (`/artesano/productos`).
  * Cliente: Historial de compras y pedidos (`/cliente/pedidos`).
* **Datos estaticos:**
  * Todas las tablas reciben datos de arreglos PHP estaticos desde sus controladores, cumpliendo con no realizar consultas a base de datos para este hito.
* **Seguridad y proteccion:**
  * Proteccion en servidor mediante middleware en todas las rutas privadas.
  * Menus de navegacion dinamicos mediante directivas `@auth`, `@guest` y metodos de verificacion de rol (`isAdmin()`, `isArtesano()`, `isCliente()`).

