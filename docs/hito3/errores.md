# Anexo C: Registro de Errores Detectados y Solucionados

Proyecto: Marketplace de Productos Artesanales
Curso: Lenguaje de Programacion III
Hito: Hito 3 - Repositorio con el 70% de avance
Periodo de registro: 13 de noviembre al 19 de noviembre de 2026

## 1. Introduccion

Durante la integracion y pruebas funcionales del avance del 70%, se identificaron incidencias tecnicas relacionadas con diseno de interfaz, integridad de datos historicos y seguridad a nivel de autorizacion de registros. A continuacion se detallan las 3 incidencias principales, su diagnostico y la solucion técnica implementada.

---

## 2. Detalle de Incidencias y Soluciones

### Error 01: Deformacion visual y salto de linea en botones de accion dentro de tablas
- **Fecha de deteccion:** 16 de noviembre de 2026
- **Modulo afectado:** Vistas de tablas (`cliente/pedidos.blade.php`, `admin/pedidos.blade.php`)
- **Descripcion del problema:**
  Al visualizar las tablas en resoluciones convencionales, los botones de accion ("Ver Detalle", "Cancelar", "Guardar") ocupaban un espacio vertical excesivo y forzaban el texto a quebrarse en dos lineas, afectando la alineacion general de la interfaz. Ademas, la llamada a fuentes externas ralentizaba la carga en local.
- **Causa raiz:**
  Se utilizaba la clase generica `btn-secondary-custom` pensada para formularios (padding de `0.5rem 1rem`) dentro de celdas `<td>` compactas, sin la propiedad `white-space: nowrap`. Adicionalmente, el layout invocaba tipografias remotas no optimizadas.
- **Solucion implementada:**
  Se declaro una nueva clase utilitaria en la hoja de estilos (`btn-sm-custom`) con `padding: 3px 8px; font-size: 12px; white-space: nowrap; line-height: 1.2;` y se configuraron fuentes nativas del sistema operativo (`-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif`).
- **Archivos modificados:**
  - `sistema-lp3/resources/css/app.css`
  - `sistema-lp3/resources/views/layouts/app.blade.php`
  - `sistema-lp3/resources/views/cliente/pedidos.blade.php`

---

### Error 02: Perdida de informacion historica al desasociar productos de pedidos
- **Fecha de deteccion:** 17 de noviembre de 2026
- **Modulo afectado:** Modelo y migracion de Pedidos (`database/migrations/`, `app/Models/Pedido.php`)
- **Descripcion del problema:**
  Si un producto modificaba su precio o llegaba a ser dado de baja, los pedidos registrados previamente alteraban su total recalculado o arrojaban error de referencia nula al intentar acceder a `$pedido->producto->nombre`.
- **Causa raiz:**
  La relacion dependia exclusivamente de la clave foranea `producto_id`, sin almacenar una instantanea inmutable de los datos al momento de la compra (precio historico y denominacion exacta del producto).
- **Solucion implementada:**
  Se refactorizo la tabla `pedidos` agregando los campos explicitos `nombre_producto` y `precio_unitario`, estableciendo `nullOnDelete()` en la relacion `producto_id`. Al momento de guardar el pedido, el controlador captura los valores actuales del producto garantizando la inmutabilidad contable del pedido.
- **Archivos modificados:**
  - `sistema-lp3/database/migrations/2026_11_13_000002_create_pedidos_table.php`
  - `sistema-lp3/app/Http/Controllers/ClienteController.php`
  - `sistema-lp3/app/Models/Pedido.php`

---

### Error 03: Vulnerabilidad de autorizacion horizontal en detalle y cancelacion de pedidos
- **Fecha de deteccion:** 17 de noviembre de 2026
- **Modulo afectado:** Controlador del Cliente (`app/Http/Controllers/ClienteController.php`)
- **Descripcion del problema:**
  Un cliente autenticado podia visualizar o cancelar pedidos pertenecientes a otros clientes simplemente modificando el parametro `id` en la ruta `/cliente/pedidos/{id}` o enviando una peticion POST a `/cliente/pedidos/{id}/cancelar`.
- **Causa raiz:**
  El metodo `show()` y `cancelar()` utilizaba `Pedido::findOrFail($id)` sin filtrar la consulta por el identificador del usuario autenticado (`Auth::id()`).
- **Solucion implementada:**
  Se agrego la restriccion `where('user_id', Auth::id())` en ambas consultas. Si un usuario intenta acceder a un identificador que no le pertenece, el sistema responde con una excepcion `ModelNotFoundException` que resulta en codigo HTTP 404, protegiendo la privacidad de los pedidos de cada cliente.
- **Archivos modificados:**
  - `sistema-lp3/app/Http/Controllers/ClienteController.php`

---

## 3. Conclusiones

La identificacion y correccion temprana de estos problemas permitio estabilizar la arquitectura del sistema antes de pasar al desarrollo de las funcionalidades finales (30%), garantizando integridad en los datos y respeto a los roles definidos.

