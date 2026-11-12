# Bitacora de Desarrollo - Hito 1

Proyecto: Marketplace de Productos Artesanales
Curso: Lenguaje de Programacion III
Docente: Mg. Omar Sulca Correa
Semestre: 2026-II

---

## Registro de Sesiones de Trabajo

| Fecha | Actividad realizada | Responsable | Dificultades y solucion |
|---|---|---|---|
| 2026-10-28 | Definicion de los objetivos del proyecto, analisis de requerimientos funcionales y actores principales (Artesano, Comprador, Administrador). | Elison Vargas Muñoz | Dificultad: Delimitar el alcance para evitar una complejidad excesiva en etapas tempranas. Solucion: Se priorizaron 8 requerimientos esenciales para el marketplace. |
| 2026-11-01 | Elaboracion de casos de uso y diagramas estructurales (diagrama de clases y diagrama de secuencia del proceso de compra). | Elison Vargas Muñoz | Dificultad: Modelar la interaccion entre artesano y comprador de forma clara. Solucion: Se separaron los flujos en diagramas de secuencia especificos. |
| 2026-11-05 | Creacion del repositorio en GitHub, instalacion del framework Laravel 11 y configuracion inicial del starter kit Laravel Breeze para autenticacion. | Elison Vargas Muñoz | Dificultad: Adaptar la plantilla base de Breeze a las necesidades del proyecto. Solucion: Se configuraron los assets iniciales con Vite y Tailwind. |
| 2026-11-08 | Definicion de la paleta de colores (Branding: primario, secundario, acento, fondo, texto) y centralizacion en variables CSS en resources/css/app.css. | Elison Vargas Muñoz | Dificultad: Asegurar que los colores respeten el contraste de lectura requerido. Solucion: Se calcularon ratios WCAG superiores a 4.5:1 y 10:1 en textos principales. |
| 2026-11-10 | Modificacion de migracion de usuarios para incluir rol (admin, artesano, cliente), actualizacion del modelo User y creacion del middleware CheckRole. | Elison Vargas Muñoz | Dificultad: Impedir que un usuario acceda a rutas privadas de otro rol escribiendo directamente la URL. Solucion: Se creo el middleware CheckRole que responde con codigo HTTP 403. |
| 2026-11-11 | Creacion de los controladores AdminController, ArtesanoController y ClienteController con datos estaticos y desarrollo de vistas Blade (formularios y tablas). | Elison Vargas Muñoz | Dificultad: Cumplir con la restriccion estricta de no consultar base de datos en las vistas del hito. Solucion: Se estructuraron arreglos estaticos en cada controlador respetando el patron MVC. |
| 2026-11-12 | Implementacion del DatabaseSeeder con usuarios de prueba para cada rol, redaccion de la matriz de navegacion, pruebas unitarias y toma de capturas de evidencia. | Elison Vargas Muñoz | Dificultad: Generar capturas de pantalla de todas las vistas y flujos de error requeridos. Solucion: Se ejecuto un entorno local automatizado para capturar las 18 evidencias solicitadas. |

