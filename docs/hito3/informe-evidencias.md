# Informe de Evidencias de Avance - Hito 3 (70%)

Proyecto: Marketplace de Productos Artesanales  
Curso: Lenguaje de Programacion III  
Docente: Evaluador del Curso  
Fecha: 19 de noviembre de 2026  
Estado del Repositorio: 70% de funcionalidades implementadas y operativas  

---

## 1. Introduccion y Resumen Ejecutivo

El presente informe documenta el cumplimiento de los objetivos establecidos para el Hito 3 de la asignatura Lenguaje de Programacion III, correspondiente al 70% de desarrollo efectivo del proyecto Marketplace de Productos Artesanales.

En esta etapa se ha consolidado la arquitectura del sistema, transitando desde las pantallas estaticas iniciales hacia un aplicativo web completamente interactivo con persistencia en base de datos relacional SQLite mediante Eloquent ORM, autorizacion basada en roles, validaciones estrictas en el servidor y una experiencia de usuario sobria y funcional.

### Resumen de logros del Hito 3:
1. **Catalogo interactivo con busqueda y filtros:** Filtrado dinamico por categoria de artesania y buscador predictivo por nombre o descripcion.
2. **Gestion de pedidos por el cliente:** Registro con validaciones, listado personal, consulta detallada e implementacion de cancelacion segura para pedidos pendientes.
3. **Modulo de administracion y supervision:** Panel para el rol administrador con gestion de usuarios conectados a la base de datos y cambio dinamico de estados de pedidos (Pendiente, En camino, Entregado, Cancelado).
4. **Script SQL completo:** Generacion y volcado de estructura de tablas y datos iniciales en `database/script.sql`.
5. **Alineacion de diseno y rendimiento:** Eliminacion de tipografias externas remotas, correccion de dimensiones de botones en tablas y estandarizacion de estilos mediante fuentes nativas del sistema.

---

## 2. Registro de Evidencias Visuales

A continuacion se presentan las 11 evidencias graficas que demuestran el funcionamiento operativo de los modulos en el entorno local.

### Evidencia 01: Catalogo de Artesanias con Busqueda y Filtros
El catalogo permite al usuario filtrar las artesanias peruanas seleccionando la categoria deseada y escribiendo terminos clave en la caja de busqueda. La consulta filtra en SQLite mediante Eloquent.

![Catalogo con busqueda y filtros](capturas/01-catalogo-busqueda-filtros.png)

---

### Evidencia 02: Listado de Pedidos del Cliente Autenticado
Muestra la relacion de compras emitidas por el cliente autenticado (`cliente@udh.edu.pe`). Los pedidos se encuentran ordenados cronologicamente e identificados por un codigo unico correlativo.

![Listado de pedidos del cliente](capturas/02-listado-pedidos-cliente.png)

---

### Evidencia 03: Formulario de Registro de Nuevo Pedido
Permite al cliente seleccionar una artesania del catalogo, especificar la cantidad requerida, la direccion de entrega en Huanuco y notas adicionales para el despacho.

![Formulario de registro de pedido](capturas/03-registro-pedido.png)

---

### Evidencia 04: Validacion de Formulario y Manejo de Errores
Demuestra la respuesta del servidor cuando el usuario envia datos incompletos o cantidades no validas (cero o valores negativos). Se despliegan alertas en rojo bajo cada campo correspondiente sin corromper la base de datos.

![Validacion de formulario con error](capturas/04-validacion-formulario-error.png)

---

### Evidencia 05: Confirmacion de Registro Exitoso del Pedido
Tras completar los campos obligatorios, el sistema almacena el registro en SQLite, calcula el monto total y redirige al listado mostrando una alerta de confirmacion en verde con el codigo asignado.

![Confirmacion de pedido exitoso](capturas/05-confirmacion-pedido-exitoso.png)

---

### Evidencia 06: Vista de Detalle de Pedido Individual
Permite al cliente revisar toda la informacion vinculada a una compra particular: desglose de producto, precio unitario, cantidad solicitada, total facturado y direccion de envio.

![Detalle del pedido del cliente](capturas/06-detalle-pedido-cliente.png)

---

### Evidencia 07: Cancelacion Segura de Pedidos Pendientes
El cliente tiene la posibilidad de cancelar pedidos que se encuentren unicamente en estado 'Pendiente'. Al confirmarse la accion, el estado cambia a 'Cancelado' y se inhabilita el boton para evitar cancelaciones redundantes.

![Cancelacion de pedido cliente](capturas/07-cancelacion-pedido-cliente.png)

---

### Evidencia 08: Modulo Administrador para Supervision de Pedidos
Vista exclusiva para el rol administrador (`admin@udh.edu.pe`) donde se supervisan todos los pedidos registrados en el sistema, permitiendo actualizar el estado operativo a 'En camino', 'Entregado' o 'Cancelado'.

![Supervision de pedidos admin](capturas/08-admin-gestion-pedidos.png)

---

### Evidencia 09: Gestion de Usuarios Conectada a Base de Datos
El listado de usuarios de administracion consulta directamente la tabla `users` de SQLite, mostrando el identificador, nombre, correo, rol asignado y fecha de registro real.

![Usuarios conectados a BD](capturas/09-admin-usuarios-bd.png)

---

### Evidencia 10: Verificacion de Datos en Accion (Consola SQLite)
Consulta directa en terminal mediante la herramienta `sqlite3` a la base de datos `database/database.sqlite`, confirmando la consistencia fisica de las tablas `users`, `productos` y `pedidos`.

![Datos en accion SQLite](capturas/10-datos-en-accion-sqlite.png)

---

### Evidencia 11: Cuadro Comparativo de Avance Hito 2 vs Hito 3
Cuadro resumen que sintetiza el crecimiento del proyecto desde el 40% (Hito 2) hasta el 70% actual (Hito 3), evidenciando el 30% de incremento funcional neto implementado.

![Comparativa Hito 2 vs Hito 3](capturas/11-comparacion-hito2-vs-hito3.png)

---

## 3. Relacion de Documentos Anexos del Hito 3

Conforme a las directivas de evaluacion, se han redactado y adjuntado los siguientes anexos tecnicos en la carpeta `docs/hito3/`:

1. **Anexo A (avance.md / avance.docx):** Tabla ponderada de estimacion y control de avance detallando el 70% completado y el 30% restante.
2. **Anexo B (pruebas.md / pruebas.docx):** Matriz de ejecucion de 8 casos de prueba manuales cubriendo autenticacion, control de roles, filtros, transacciones y cancelaciones.
3. **Anexo C (errores.md / errores.docx):** Registro de incidencias tecnicas detectadas durante el desarrollo (botones desbordados, inmutabilidad historica de pedidos y autorizacion horizontal) junto con su solucion.
4. **Anexo D (plan.md / plan.docx):** Plan de trabajo para el 30% restante proyectado del 20 al 30 de noviembre, detallando cronograma y matriz de riesgos.
5. **Anexo E (docs/bitacora.md / docs/bitacora.docx):** Bitacora de desarrollo actualizada con registro de horas y actividades distribuidas en multiples sesiones de trabajo.

---

## 4. Conclusiones

El avance del 70% alcanzado en el Hito 3 proporciona una plataforma estable, funcional y fiel a los requerimientos de la asignatura, dejando el camino completamente preparado para culminar con el carrito persistente, la pasarela de pagos simulada y los reportes finales en la entrega del Hito Final.

