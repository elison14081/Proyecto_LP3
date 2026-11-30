# Matriz de Navegacion (Sistema Completo)

Definicion de rutas, controladores, metodos HTTP y permisos de acceso para cada tipo de usuario del sistema.

---

## 1. Niveles de Acceso

* **Invitado:** Usuario sin iniciar sesion. Puede acceder a la pagina de bienvenida, al formulario de inicio de sesion y al registro de cuentas (rol cliente por defecto).
* **Administrador:** Usuario autenticado con rol `admin`. Tiene acceso al dashboard principal, CRUD completo de productos, supervision y actualizacion de estados de pedidos, gestion de usuarios y reportes de ventas con exportacion CSV.
* **Cliente:** Usuario autenticado con rol `cliente`. Tiene acceso al dashboard principal, catalogo de artesanias con busqueda y filtros, carrito de compras con metodo de pago, historial de pedidos, pedido directo, vista de detalle, comprobante imprimible y cancelacion de pedidos pendientes.

El acceso no autorizado esta protegido mediante el middleware `auth` y el middleware personalizado `role` (`CheckRole`). Si un invitado intenta ingresar a una ruta privada, es redirigido a `/login`. Si un usuario autenticado accede a una ruta de otro rol, recibe HTTP 403.

---

## 2. Matriz de Rutas y Permisos

| Metodo | URL | Nombre de Ruta | Controlador / Accion | Roles Permitidos | Acceso No Autorizado |
|---|---|---|---|---|---|
| GET | `/` | `home` | Closure (`welcome`) | Invitado, Admin, Cliente | Acceso publico |
| GET | `/login` | `login` | `AuthenticatedSessionController@create` | Invitado | Redirige a dashboard |
| POST | `/login` | - | `AuthenticatedSessionController@store` | Invitado | Inicia sesion |
| GET | `/register` | `register` | `RegisteredUserController@create` | Invitado | Redirige a dashboard |
| POST | `/register` | - | `RegisteredUserController@store` | Invitado | Crea usuario `cliente` |
| POST | `/logout` | `logout` | `AuthenticatedSessionController@destroy` | Autenticado | Cierra sesion |
| GET | `/dashboard` | `dashboard` | Closure (`dashboard`) | Admin, Cliente | Invitado: login |
| GET | `/admin/usuarios` | `admin.usuarios` | `AdminController@usuarios` | Solo Administrador | Invitado: login. Cliente: 403 |
| GET | `/admin/productos` | `admin.productos` | `AdminController@productos` | Solo Administrador | Invitado: login. Cliente: 403 |
| GET | `/admin/productos/crear` | `admin.productos.crear` | `AdminController@crearProducto` | Solo Administrador | Invitado: login. Cliente: 403 |
| POST | `/admin/productos` | `admin.productos.guardar` | `AdminController@guardarProducto` | Solo Administrador | Invitado: login. Cliente: 403 |
| GET | `/admin/productos/{id}/editar` | `admin.productos.editar` | `AdminController@editarProducto` | Solo Administrador | Invitado: login. Cliente: 403 |
| PUT | `/admin/productos/{id}` | `admin.productos.actualizar` | `AdminController@actualizarProducto` | Solo Administrador | Invitado: login. Cliente: 403 |
| DELETE | `/admin/productos/{id}` | `admin.productos.eliminar` | `AdminController@eliminarProducto` | Solo Administrador | Invitado: login. Cliente: 403 |
| GET | `/admin/pedidos` | `admin.pedidos` | `AdminController@pedidos` | Solo Administrador | Invitado: login. Cliente: 403 |
| POST | `/admin/pedidos/{id}/estado` | `admin.pedidos.estado` | `AdminController@actualizarEstado` | Solo Administrador | Invitado: login. Cliente: 403 |
| GET | `/admin/reportes` | `admin.reportes` | `AdminController@reportes` | Solo Administrador | Invitado: login. Cliente: 403 |
| GET | `/admin/reportes/csv` | `admin.reportes.csv` | `AdminController@exportarCsv` | Solo Administrador | Invitado: login. Cliente: 403 |
| GET | `/cliente/productos` | `cliente.productos` | `ClienteController@productos` | Solo Cliente | Invitado: login. Admin: 403 |
| GET | `/cliente/carrito` | `cliente.carrito` | `CarritoController@index` | Solo Cliente | Invitado: login. Admin: 403 |
| POST | `/cliente/carrito/agregar` | `cliente.carrito.agregar` | `CarritoController@agregar` | Solo Cliente | Invitado: login. Admin: 403 |
| POST | `/cliente/carrito/actualizar/{id}` | `cliente.carrito.actualizar` | `CarritoController@actualizar` | Solo Cliente | Invitado: login. Admin: 403 |
| POST | `/cliente/carrito/eliminar/{id}` | `cliente.carrito.eliminar` | `CarritoController@eliminar` | Solo Cliente | Invitado: login. Admin: 403 |
| POST | `/cliente/carrito/vaciar` | `cliente.carrito.vaciar` | `CarritoController@vaciar` | Solo Cliente | Invitado: login. Admin: 403 |
| POST | `/cliente/carrito/confirmar` | `cliente.carrito.confirmar` | `CarritoController@procesarCompra` | Solo Cliente | Invitado: login. Admin: 403 |
| GET | `/cliente/pedidos` | `cliente.pedidos` | `ClienteController@pedidos` | Solo Cliente | Invitado: login. Admin: 403 |
| GET | `/cliente/pedidos/{id}` | `cliente.pedidos.show` | `ClienteController@show` | Solo Cliente | Invitado: login. Admin: 403 |
| GET | `/cliente/pedidos/{id}/comprobante` | `cliente.pedidos.comprobante` | `ClienteController@comprobante` | Solo Cliente | Invitado: login. Admin: 403 |
| POST | `/cliente/pedidos/{id}/cancelar` | `cliente.pedidos.cancelar` | `ClienteController@cancelar` | Solo Cliente | Invitado: login. Admin: 403 |
| GET | `/cliente/formulario` | `cliente.formulario` | `ClienteController@create` | Solo Cliente | Invitado: login. Admin: 403 |
| POST | `/cliente/guardar` | `cliente.guardar` | `ClienteController@store` | Solo Cliente | Invitado: login. Admin: 403 |
| GET | `/profile` | `profile.edit` | `ProfileController@edit` | Admin, Cliente | Invitado: login |
