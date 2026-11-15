# Tabla de Avance del Modulo Cliente - Hito 2

Estado de las funcionalidades desarrolladas para el modulo principal del cliente en el Marketplace de Productos Artesanales.

---

## Estado de Funcionalidades

| Funcionalidad del modulo | Estado | Commit o pull request | Observaciones |
|---|---|---|---|
| Catalogo de productos artesanales | Completada | `1e23269` | Listado dinamico de artesanias con precio, stock y origen desde la base de datos. |
| Consulta de historial de pedidos | Completada | `1e23269` | Muestra unicamente los pedidos asociados al cliente autenticado en tiempo real. |
| Formulario de registro de pedidos | Completada | `a6923c6` | Permite seleccionar del catalogo o ingresar producto personalizado, con calculo de total. |
| Validacion de datos de entrada | Completada | `a6923c6` | Reglas de validacion en backend para campos obligatorios, cantidades minimas y longitudes. |
| Persistencia real en base de datos | Completada | `caa7254` | Tablas `productos` y `pedidos` en SQLite con relaciones de clave foranea hacia `users`. |
| Control de acceso y proteccion de rutas | Completada | `a6923c6` | Acceso exclusivo para rol `cliente` mediante middleware; devuelve error 403 a administradores. |
| Datos de prueba con seeders | Completada | `a1106e1` | Seeders para poblar el catalogo y pedidos iniciales para demostracion inmediata. |

