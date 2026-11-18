# Anexo A: Tabla de Estimacion y Control de Avance (70%)

Proyecto: Marketplace de Productos Artesanales
Curso: Lenguaje de Programacion III
Hito: Hito 3 - Repositorio con el 70% de avance y evidencias
Fecha de evaluacion: 19 de noviembre de 2026

## 1. Resumen de Estado del Proyecto

El proyecto ha alcanzado el 70% de desarrollo efectivo segun los requerimientos funcionales establecidos en la planificacion inicial. Se cuenta con el flujo funcional completo de navegacion publica, autenticacion con control de accesos, catalogo de productos con busqueda y filtros, registro y gestion de pedidos por parte de los clientes, y panel administrativo para la supervision y actualizacion de estados de pedidos y usuarios.

El 30% restante corresponde a la integracion de la pasarela de pagos simulada con carrito persistente, y al modulo de reportes analiticos con exportacion en PDF/Excel.

## 2. Tabla Ponderada de Avance por Modulos

| Modulo / Funcionalidad | Descripcion Funcional | Archivos Principales Involucrados | Peso Relativo | Estado de Avance | Aporte Ponderado |
| :--- | :--- | :--- | :---: | :---: | :---: |
| 1. Autenticacion y Roles | Login, registro, cierre de sesion y middleware CheckRole para separar acceso entre admin y cliente. | `app/Http/Middleware/CheckRole.php`, `routes/web.php`, `routes/auth.php` | 15% | 100% (Completado) | 15.0% |
| 2. Base de Datos y Persistencia | Diseno relacional con migraciones para usuarios, productos y pedidos con claves foraneas y seeders. | `database/migrations/*`, `database/seeders/*`, `database/script.sql` | 15% | 100% (Completado) | 15.0% |
| 3. Catalogo de Artesanias | Listado dinamico de productos, filtrado por categoria y busqueda por texto en tiempo real. | `app/Http/Controllers/ClienteController.php`, `resources/views/cliente/productos.blade.php` | 15% | 100% (Completado) | 15.0% |
| 4. Gestion de Pedidos (Cliente) | Listado de pedidos personales, formulario con validaciones, vista de detalle y cancelacion de pedidos pendientes. | `app/Models/Pedido.php`, `resources/views/cliente/pedidos.blade.php`, `resources/views/cliente/detalle.blade.php`, `resources/views/cliente/formulario.blade.php` | 15% | 100% (Completado) | 15.0% |
| 5. Administracion y Supervision | Tabla de usuarios conectada a base de datos y modulo de supervision de pedidos con actualizacion de estado en linea. | `app/Http/Controllers/AdminController.php`, `resources/views/admin/pedidos.blade.php`, `resources/views/admin/usuarios.blade.php` | 15% | 66.7% (Parcial) | 10.0% |
| 6. Carrito y Pasarela de Pago | Carrito de compras en sesion/base de datos y pasarela de pago simulada con generacion de comprobante. | Pendiente para Hito Final | 15% | 0% (Pendiente) | 0.0% |
| 7. Modulo de Reportes y Exportacion | Generacion de reportes consolidados de ventas en PDF y exportacion de datos a formato Excel. | Pendiente para Hito Final | 10% | 0% (Pendiente) | 0.0% |
| **TOTAL** | **Consolidado General de la Plataforma** | | **100%** | | **70.0%** |

## 3. Justificacion Tecnica del 70% Alcanzado

1. Se ha superado la etapa de vistas estaticas; todas las consultas y operaciones del cliente y administrador se realizan contra la base de datos relacional SQLite mediante Eloquent ORM.
2. Se implementaron validaciones de servidor estrictas en la creacion de pedidos y en el cambio de estado de pedidos.
3. Se garantizo el aislamiento de perfiles de usuario (un cliente no puede ver ni modificar pedidos de otros clientes ni ingresar a rutas reservadas para el rol admin).

