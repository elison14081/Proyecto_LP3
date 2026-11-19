# Anexo D: Plan de Trabajo para el 30% Restante del Proyecto

Proyecto: Marketplace de Productos Artesanales
Curso: Lenguaje de Programacion III
Hito: Hito 3 - Repositorio con el 70% de avance
Periodo proyectado: 20 de noviembre al 30 de noviembre de 2026

## 1. Alcance del 30% Pendiente

Habiendo alcanzado el 70% funcional con la autenticacion, control de roles, catalogo filtrable, registro y gestion de pedidos y panel administrativo basico, el 30% restante se focaliza en el cierre de la experiencia de compra y las herramientas gerenciales de reporte:

1. **Modulo de Carrito de Compras (10%):**
   - Incorporacion de carrito persistente en sesion con soporte de agregacion multiple de artesanias.
   - Control dinamico de stock en tiempo real para evitar sobreventa.
   - Resumen previo de compra con calculo de flete e impuestos.

2. **Pasarela de Pago Simulada y Comprobante (10%):**
   - Pasarela simulada para recepcion de pagos con tarjeta de debito/credito o billetera digital (Yape/Plin).
   - Generacion automatica de orden de compra y comprobante electronico en PDF (boleta/factura).

3. **Modulo de Reportes y Exportacion (10%):**
   - Dashboard con metricas clave para el administrador (total de ventas del mes, artesanias mas vendidas, clientes frecuentes).
   - Exportacion de reportes a formatos PDF y hoja de calculo Excel (.xlsx).

---

## 2. Cronograma de Actividades Pendientes

| Codigo | Tarea o Actividad | Fecha Inicio | Fecha Fin | Entregable Esperado |
| :---: | :--- | :---: | :---: | :--- |
| T-01 | Diseno del modelo de datos para items de carrito y sesion | 20/11/2026 | 21/11/2026 | Migracion `carrito_items` y controlador de carrito |
| T-02 | Interfaz de usuario para vista de carrito y actualizacion de cantidades | 22/11/2026 | 23/11/2026 | Vista Blade interactiva de carrito con totales |
| T-03 | Implementacion de formulario de checkout y pasarela simulada | 24/11/2026 | 25/11/2026 | Formulario de pago seguro con validacion de tarjeta |
| T-04 | Generacion de comprobante de pago en formato PDF (DomPDF) | 26/11/2026 | 27/11/2026 | Descarga de boleta de venta en formato PDF |
| T-05 | Panel de reportes estadisticos para rol administrador | 28/11/2026 | 29/11/2026 | Vistas con resumen de ingresos y productos lideres |
| T-06 | Pruebas integrales de extremo a extremo y entrega final (100%) | 30/11/2026 | 30/11/2026 | Repositorio completo con manual de usuario |

---

## 3. Matriz de Gestion de Riesgos y Mitigacion

| ID | Riesgo Identificado | Probabilidad | Impacto | Estrategia de Mitigacion |
| :---: | :--- | :---: | :---: | :--- |
| R-01 | Complejidad en la libreria de generacion de PDF (DomPDF) en servidor local | Media | Alto | Utilizar plantillas HTML/CSS puras con estilos inline basicos para asegurar compatibilidad total sin requerir dependencias de Node. |
| R-02 | Concurrencia en la reduccion de stock de artesanias durante compras simultaneas | Baja | Medio | Emplear transacciones de base de datos (`DB::transaction`) y bloqueos pesimistas (`lockForUpdate`) al procesar el checkout. |
| R-03 | Tiempo ajustado para la fecha de presentacion final | Media | Alto | Priorizar funcionalidades criticas de compra antes de elementos graficos avanzados; mantener arquitectura simple y probada. |

---

## 4. Compromiso de Entrega

El desarrollo continuara de manera modular y versionada en ramas Git especificas para cada funcionalidad pendiente, garantizando que para la entrega final el sistema alcance el 100% de la funcionalidad requerida por el docente del curso.

