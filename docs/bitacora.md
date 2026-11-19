# Bitacora de Desarrollo

Registro de actividades y sesiones de trabajo del proyecto.

---

## Registro de Sesiones

| Fecha | Actividad realizada | Tiempo | Dificultades y solucion |
|---|---|---|---|
| 2026-10-28 | Analisis de requerimientos funcionales y definicion de los tipos de usuario. | 3h | Dificultad: Delimitar el alcance inicial del sistema. Solucion: Se definieron las funciones esenciales para la primera entrega. |
| 2026-11-01 | Elaboracion del diseno inicial de la navegacion y casos de uso del sistema. | 2.5h | Dificultad: Ordenar las rutas segun el rol del usuario. Solucion: Se diseno una matriz de rutas y permisos. |
| 2026-11-05 | Instalacion de Laravel 11 e integracion de Laravel Breeze para el sistema de autenticacion. | 3h | Dificultad: Configuracion de las herramientas del framework. Solucion: Se instalaron las dependencias mediante Composer y npm. |
| 2026-11-08 | Definicion de la paleta de colores y aplicacion mediante variables CSS en la hoja de estilos. | 2h | Dificultad: Evitar estilos en linea y colores duplicados. Solucion: Se centralizaron los colores en app.css con variables CSS. |
| 2026-11-10 | Agregado de columna de rol en la migracion de usuarios, creacion de seeder y desarrollo de middleware de proteccion. | 3.5h | Dificultad: Bloqueo de rutas segun el tipo de usuario. Solucion: Se configuro un middleware que devuelve error 403 cuando no corresponde el rol. |
| 2026-11-11 | Creacion de controladores y vistas con datos estaticos para administrador y cliente (tablas y formularios con validacion). | 3h | Dificultad: Mostrar datos de ejemplo sin consultar base de datos. Solucion: Se definieron arreglos PHP estaticos en los controladores. |
| 2026-11-12 | Revision y simplificacion del diseno de la interfaz, realizacion de pruebas de flujo y captura de evidencias del sistema. | 2.5h | Dificultad: Mantener un diseno limpio y sobrio. Solucion: Se simplificaron las vistas y se generaron capturas completas de las funcionalidades. |
| 2026-11-13 | Creacion de modelos Eloquent Producto y Pedido, migraciones en SQLite y relaciones con la tabla users (Hito 2). | 3h | Dificultad: Disenar las claves foraneas y estados de pedido. Solucion: Se definieron relaciones belongsTo y hasMany en los modelos. |
| 2026-11-13 | Implementacion del controlador ClienteController para consultas de catalogo y pedidos desde base de datos. | 2.5h | Dificultad: Filtrar los pedidos exclusivamente del usuario autenticado. Solucion: Se aplico filtro por user_id con Auth::id() en la consulta. |
| 2026-11-14 | Creacion de vistas Blade interactivas: catalogo con precios/stock, tabla de pedidos dinamica y formulario con validacion. | 3.5h | Dificultad: Permitir seleccion de producto o ingreso manual. Solucion: Se integro un select opcional y campo de texto alternativo. |
| 2026-11-14 | Creacion de ProductoSeeder y PedidoSeeder con datos reales y ejecucion de migraciones limpias en SQLite. | 2h | Dificultad: Asegurar que los pedidos de prueba coincidan con los productos del catalogo. Solucion: Se relacionaron los seeders por IDs de producto. |
| 2026-11-15 | Elaboracion de la tabla de avance del modulo cliente y redaccion de la matriz con 5 casos de prueba manuales. | 2h | Dificultad: Describir pasos claros y resultados reproducibles. Solucion: Se estructuro la plantilla con pasos numerados y estados. |
| 2026-11-16 | Ejecucion de pruebas de extremo a extremo, generacion de evidencias visuales y elaboracion del informe del Hito 2. | 3h | Dificultad: Documentar el dato antes y despues del registro en la interfaz y en SQLite. Solucion: Se capturaron las pantallas y la consulta en consola. |
| 2026-11-16 | Refactorizacion de estilos de botones en tablas y estandarizacion a tipografias del sistema. | 2h | Dificultad: Deformacion de botones en celdas compactas. Solucion: Se creo la clase utilitaria btn-sm-custom con tamanos fijos y nowrap. |
| 2026-11-16 | Implementacion de formulario de busqueda y filtros combinados por categoria en catalogo. | 2.5h | Dificultad: Combinar condiciones cuando la categoria o el texto vienen vacios. Solucion: Uso de clausulas when() en Eloquent. |
| 2026-11-17 | Desarrollo de vista de detalle de pedido y logica de cancelacion con verificacion de propiedad. | 3h | Dificultad: Impedir que un cliente cancele pedidos ajenos alterando el ID. Solucion: Filtro estricto por user_id en la consulta. |
| 2026-11-17 | Modulo de administracion para supervision global y actualizacion de estados de pedidos. | 3h | Dificultad: Validacion estricta de estados permitidos. Solucion: Validacion con regla in:Pendiente,En camino,Entregado,Cancelado en el controlador. |
| 2026-11-18 | Conexion del listado de usuarios de administracion a la base de datos y exportacion de script SQL. | 2.5h | Dificultad: Mantener integridad referencial en el volcado de tablas. Solucion: Generacion de script SQL completo con DDL y DML. |
| 2026-11-18 | Elaboracion de tabla ponderada de avance al 70% y diseno de 8 casos de prueba manuales. | 2h | Dificultad: Ponderar con precision el peso de modulos concluidos y pendientes. Solucion: Asignacion de porcentajes sobre la arquitectura total. |
| 2026-11-19 | Ejecucion de bateria de pruebas, registro de incidencias resueltas, plan del 30% restante e informe. | 3.5h | Dificultad: Obtener capturas limpias con datos reales de la base de datos sin elementos residuales. Solucion: Pruebas locales controladas y compilacion de informe. |
