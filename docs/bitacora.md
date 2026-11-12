# Bitacora de Desarrollo

Registro de actividades y sesiones de trabajo del proyecto.

---

## Registro de Sesiones

| Fecha | Actividad realizada | Dificultades y solucion |
|---|---|---|
| 2026-10-28 | Analisis de requerimientos funcionales y definicion de los tipos de usuario. | Dificultad: Delimitar el alcance inicial del sistema. Solucion: Se definieron las funciones esenciales para la primera entrega. |
| 2026-11-01 | Elaboracion del diseno inicial de la navegacion y casos de uso del sistema. | Dificultad: Ordenar las rutas segun el rol del usuario. Solucion: Se diseno una matriz de rutas y permisos. |
| 2026-11-05 | Instalacion de Laravel 11 e integracion de Laravel Breeze para el sistema de autenticacion. | Dificultad: Configuracion de las herramientas del framework. Solucion: Se instalaron las dependencias mediante Composer y npm. |
| 2026-11-08 | Definicion de la paleta de colores y aplicacion mediante variables CSS en la hoja de estilos. | Dificultad: Evitar estilos en linea y colores duplicados. Solucion: Se centralizaron los colores en app.css con variables CSS. |
| 2026-11-10 | Agregado de columna de rol en la migracion de usuarios, creacion de seeder y desarrollo de middleware de proteccion. | Dificultad: Bloqueo de rutas segun el tipo de usuario. Solucion: Se configuro un middleware que devuelve error 403 cuando no corresponde el rol. |
| 2026-11-11 | Creacion de controladores y vistas con datos estaticos para administrador y cliente (tablas y formularios con validacion). | Dificultad: Mostrar datos de ejemplo sin consultar base de datos. Solucion: Se definieron arreglos PHP estaticos en los controladores. |
| 2026-11-12 | Revision y simplificacion del diseno de la interfaz, realizacion de pruebas de flujo y captura de evidencias del sistema. | Dificultad: Mantener un diseno limpio y sobrio. Solucion: Se simplificaron las vistas y se generaron capturas completas de las funcionalidades. |
