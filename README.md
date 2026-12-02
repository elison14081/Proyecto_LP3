# Marketplace de Productos Artesanales

Plataforma web desarrollada con Laravel y SQLite bajo el patron Modelo-Vista-Controlador (MVC) para la gestion de un catalogo de productos artesanales, control de inventario, carrito de compras, pedidos de clientes y administracion de ventas.

---

## Credenciales de Prueba

Para la revision del sistema y sus niveles de acceso, los seeders generan las siguientes cuentas de prueba:

| Rol | Correo Electronico | Contrasena | Descripcion de Acceso |
|---|---|---|---|
| Administrador | `admin@udh.edu.pe` | `password123` | CRUD de productos, supervision de pedidos, listado de usuarios y reportes CSV |
| Cliente | `cliente@udh.edu.pe` | `password123` | Catalogo con filtros, carrito de compras, pedidos, comprobante y cancelacion |

---

## Requisitos del Sistema

* PHP 8.3 o superior (con extensiones `pdo_sqlite` y `sqlite3`)
* Composer
* Node.js y npm
* Git

---

## Pasos para la Instalacion y Ejecucion (Clon Nuevo)

1. Ingresar a la carpeta del proyecto Laravel:
```bash
cd sistema-lp3
```

2. Instalar dependencias de backend y frontend:
```bash
composer install
npm install
npm run build
```

3. Configurar archivo de entorno local y generar clave de aplicacion:
```bash
cp .env.example .env
php artisan key:generate
```

4. Crear la base de datos SQLite y ejecutar migraciones junto con los seeders:
```bash
touch database/database.sqlite
php artisan migrate:fresh --seed
```

5. Iniciar el servidor local de desarrollo:
```bash
php artisan serve
```

La aplicacion estara disponible en `http://127.0.0.1:8000`.

---

## Modulos Implementados

* **Publico (Invitado):**
  * `/`: Pagina de bienvenida publica.
  * `/login`: Inicio de sesion.
  * `/register`: Registro de cuentas nuevas con rol `cliente`.

* **Modulo Administrador (`role:admin`):**
  * `/admin/productos`: Listado, creacion, edicion y eliminacion de artesanias en la base de datos.
  * `/admin/pedidos`: Supervision global de pedidos y actualizacion de estados (`Pendiente`, `En camino`, `Entregado`, `Cancelado`).
  * `/admin/usuarios`: Listado de usuarios registrados con conteo de pedidos.
  * `/admin/reportes`: Resumen de ventas e inventario con filtros, impresion y exportacion en CSV.

* **Modulo Cliente (`role:cliente`):**
  * `/cliente/productos`: Catalogo con filtro por categoria, busqueda por texto y agregado rapido al carrito.
  * `/cliente/carrito`: Carrito de compras en sesion, actualizacion de cantidades, metodo de pago y descuento transaccional de stock.
  * `/cliente/pedidos`: Historial personal de pedidos, vista de detalle, comprobante imprimible y cancelacion con restauracion de stock.
  * `/cliente/formulario`: Formulario directo de pedido con validacion de stock y metodo de pago.

---

## Documentacion del Proyecto

* `docs/Informe_Final_Proyecto_LP3.docx`: Documento Word final con analisis reformulado, diseño UML, evidencias de desarrollo y guion de presentacion.
* `docs/diagramas_final/`: Diagramas UML de casos de uso, clases, secuencia y modelo relacional de datos.
* `docs/capturas_final/`: Capturas de pantalla del sistema completo en funcionamiento.
* `docs/bitacora.md` y `docs/bitacora.docx`: Bitacora consolidada del proyecto.
* `docs/matriz_navegacion.md`: Matriz completa de rutas y permisos por rol.
* `database/script.sql`: Script SQL completo de la base de datos SQLite.
