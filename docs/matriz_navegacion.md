# Matriz de Navegacion del Sistema - Hito 1

Proyecto: Marketplace de Productos Artesanales
Curso: Lenguaje de Programacion III
Docente: Mg. Omar Sulca Correa

---

## 1. Descripcion General

Para el avance del Hito 1 se definieron los dos tipos de usuario requeridos mas el invitado:
* **Invitado (Guest):** Puede ver la pagina de bienvenida y acceder al formulario de login y registro.
* **Administrador (admin):** Tiene acceso a su dashboard, a la tabla de usuarios registrados y al formulario de categorias.
* **Cliente (cliente):** Tiene acceso a su dashboard, a la tabla de pedidos y al formulario de nuevo pedido.

Las rutas privadas estan protegidas mediante el middleware `auth` y el middleware personalizado `role`.

---

## 2. Matriz de Rutas y Permisos

| Metodo | URL | Nombre de Ruta | Controlador / Accion | Roles Permitidos | Tipo de Vista | Acceso No Autorizado |
|---|---|---|---|---|---|---|
| GET | `/` | `home` | Closure (welcome) | Todos (Invitado, Admin, Cliente) | Bienvenida | Acceso publico |
| GET | `/login` | `login` | `AuthenticatedSessionController@create` | Invitado | Autenticacion | Redirige a dashboard si esta autenticado |
| POST | `/login` | - | `AuthenticatedSessionController@store` | Invitado | Accion | Inicia sesion |
| GET | `/register` | `register` | `RegisteredUserController@create` | Invitado | Registro | Redirige a dashboard si esta autenticado |
| POST | `/register` | - | `RegisteredUserController@store` | Invitado | Accion | Registra usuario con rol cliente |
| POST | `/logout` | `logout` | `AuthenticatedSessionController@destroy` | Autenticado | Accion | Cierra sesion |
| GET | `/dashboard` | `dashboard` | Closure (dashboard) | Admin, Cliente | Dashboard | Redirige a login si es invitado |
| GET | `/admin/usuarios` | `admin.usuarios` | `AdminController@usuarios` | Solo Administrador | Tabla (Usuarios) | Invitado: login. Cliente: 403 |
| GET | `/admin/formulario` | `admin.formulario` | `AdminController@create` | Solo Administrador | Formulario (Categoria) | Invitado: login. Cliente: 403 |
| POST | `/admin/guardar` | `admin.guardar` | `AdminController@store` | Solo Administrador | Accion (Validacion) | Invitado: login. Cliente: 403 |
| GET | `/cliente/pedidos` | `cliente.pedidos` | `ClienteController@pedidos` | Solo Cliente | Tabla (Pedidos) | Invitado: login. Admin: 403 |
| GET | `/cliente/formulario` | `cliente.formulario` | `ClienteController@create` | Solo Cliente | Formulario (Pedido) | Invitado: login. Admin: 403 |
| POST | `/cliente/guardar` | `cliente.guardar` | `ClienteController@store` | Solo Cliente | Accion (Validacion) | Invitado: login. Admin: 403 |
| GET | `/profile` | `profile.edit` | `ProfileController@edit` | Admin, Cliente | Perfil | Redirige a login si es invitado |

---

## 3. Resumen de Vistas Implementadas

* **Administrador:**
  * Tabla: `resources/views/admin/usuarios.blade.php` (muestra datos de ejemplo estaticos).
  * Formulario: `resources/views/admin/formulario.blade.php` (incluye `@csrf`, campos requeridos y validacion).
* **Cliente:**
  * Tabla: `resources/views/cliente/pedidos.blade.php` (muestra datos de ejemplo estaticos).
  * Formulario: `resources/views/cliente/formulario.blade.php` (incluye `@csrf`, campos requeridos y validacion).
