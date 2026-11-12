# Matriz de Navegacion

Definicion de rutas, controladores, metodos HTTP y permisos de acceso para cada tipo de usuario del sistema.

---

## 1. Niveles de Acceso

* **Invitado:** Usuario sin iniciar sesion. Puede acceder a la pagina de bienvenida, a la pantalla de login y al formulario de registro.
* **Administrador:** Usuario autenticado con rol `admin`. Tiene acceso al dashboard principal, a la tabla de usuarios y al formulario de categorias.
* **Cliente:** Usuario autenticado con rol `cliente`. Tiene acceso al dashboard principal, a la tabla de pedidos y al formulario de nuevo pedido.

El acceso no autorizado esta protegido mediante el middleware `auth` y el middleware personalizado `role`. Si un usuario invitado intenta entrar a una ruta privada, es redirigido a `/login`. Si un usuario autenticado intenta acceder a una ruta que no corresponde a su rol, recibe una respuesta HTTP 403.

---

## 2. Matriz de Rutas y Permisos

| Metodo | URL | Nombre de Ruta | Controlador / Accion | Roles Permitidos | Tipo de Vista | Acceso No Autorizado |
|---|---|---|---|---|---|---|
| GET | `/` | `home` | Closure (welcome) | Invitado, Admin, Cliente | Bienvenida | Acceso publico |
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

## 3. Vistas Implementadas

* **Administrador:**
  * Tabla: `resources/views/admin/usuarios.blade.php` (listado con datos de ejemplo estaticos).
  * Formulario: `resources/views/admin/formulario.blade.php` (registro de categorias con directiva `@csrf` y gestion de errores).
* **Cliente:**
  * Tabla: `resources/views/cliente/pedidos.blade.php` (listado de pedidos con datos de ejemplo estaticos).
  * Formulario: `resources/views/cliente/formulario.blade.php` (registro de pedidos con directiva `@csrf` y gestion de errores).
