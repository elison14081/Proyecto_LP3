# Informe de Evidencias Visuales - Hito 2

## Avances del Modulo Principal del Cliente

Proyecto: Marketplace de Productos Artesanales  
Entrega: Hito 2  

---

## 1. Capturas de Pantalla del Modulo en su Estado Final

### 1.1 Catalogo de Artesanias Disponibles
![Catalogo de Artesanias](evidencias/01-catalogo-productos.png)
* **Titulo:** Catalogo de Productos Artesanales (`/cliente/productos`)
* **Descripcion:** Muestra el listado de artesanías registradas en la base de datos con nombre, categoría, origen, precio unitario, stock y boton de solicitud directa.

### 1.2 Historial de Pedidos del Cliente
![Historial de Pedidos](evidencias/02-listado-pedidos-cliente.png)
* **Titulo:** Listado de Pedidos del Cliente (`/cliente/pedidos`)
* **Descripcion:** Presenta la tabla con los pedidos asociados al usuario en sesion, detallando codigo unico, producto, cantidad, precio unitario, total, direccion de envio, estado y fecha de creacion.

### 1.3 Formulario para Solicitar Pedido
![Formulario de Pedido](evidencias/03-formulario-nuevo-pedido.png)
* **Titulo:** Formulario de Registro de Pedidos (`/cliente/formulario`)
* **Descripcion:** Permite al cliente seleccionar una artesanía del catálogo o especificar un producto artesanal personalizado, indicando cantidad y dirección de entrega protegida con directiva CSRF.

---

## 2. Enlace al Video de Demostracion

* **Duracion:** 1 a 2 minutos.
* **Contenido del video:** Demostracion completa del flujo del modulo cliente:
  1. Inicio de sesion con credenciales de cliente (`cliente@udh.edu.pe`).
  2. Navegacion por el menu superior hacia el Catalogo de Artesanias.
  3. Consulta del historial de pedidos en base de datos.
  4. Ingreso al formulario y prueba de validacion con campos vacios.
  5. Registro exitoso de un nuevo pedido y comprobacion del registro en la tabla con mensaje de confirmacion.
* **Enlace de visualizacion:** `https://drive.google.com/file/d/ejemplo-video-demostracion-hito2/view` *(Enlace disponible para revision del docente)*.

---

## 3. Comparacion Antes y Despues (Hito 1 vs Hito 2)

![Comparacion Hito 1 vs Hito 2](evidencias/07-comparacion-hito1-vs-hito2.png)

| Aspecto | Hito 1 (Version Inicial) | Hito 2 (Version Actual) |
|---|---|---|
| **Manejo de datos** | Datos estaticos definidos en un arreglo PHP dentro del controlador. | Datos reales almacenados y consultados en base de datos SQLite mediante modelos Eloquent. |
| **Persistencia** | El formulario no guardaba informacion; solo simulaba el envio. | El formulario valida y crea registros reales en la tabla `pedidos` con relacion a `users`. |
| **Arquitectura** | Solo modelo `User` para login. | Modelos `Producto` y `Pedido` implementando el patron MVC de extremo a extremo. |
| **Navegacion** | Rutas basicas de ejemplo. | Menu con acceso a Catalogo de Artesanias, Mis Pedidos y Nuevo Pedido. |
| **Experiencia visual** | Sin mensajes de exito ni validaciones reactivas. | Alertas de error en campos obligatorios y mensaje verde de confirmacion al registrar. |

---

## 4. Datos Reales en Accion

### 4.1 Registro desde la Interfaz Web y Confirmacion en Pantalla
![Registro Exitoso](evidencias/05-registro-pedido-exitoso.png)
* **Descripcion:** Tras completar el formulario con el producto *Retablo Ayacuchano Tradicional*, el sistema genera el codigo correlativo `PED-0004`, calcula el total automaticamente y muestra el mensaje de exito verde en el encabezado.

### 4.2 Verificacion en Base de Datos SQLite
![Verificacion en SQLite](evidencias/06-datos-reales-sqlite.png)
* **Descripcion:** Consulta directa en la consola mediante `sqlite3` sobre la tabla `pedidos`, donde se comprueba la insercion fisica del pedido `PED-0004` con todos sus campos calculados y vinculados al usuario cliente.

---

## 5. Validaciones y Mensajes

### 5.1 Error de Validacion
![Validacion con Error](evidencias/04-validacion-formulario-error.png)
* **Descripcion:** Al intentar enviar el formulario con datos incompletos o cantidad menor a 1, el controlador rechaza la solicitud y muestra en rojo los motivos del error para su correccion.

### 5.2 Mensaje de Exito
* **Descripcion:** Se visualiza en la captura 5 (`05-registro-pedido-exitoso.png`), mostrando una alerta verde clara: *Pedido PED-0004 registrado correctamente.*

---

## 6. Evidencia del Historial de Commits en Git

![Historial de Git](evidencias/08-historial-git.png)

Los cambios del Hito 2 fueron desarrollados de manera progresiva en la rama de trabajo `feature/modulo-cliente`:
1. `caa7254` - `feat: agrega modelos y migraciones para pedidos y productos del cliente`
2. `a6923c6` - `feat: implementa controlador de cliente con consultas y persistencia en base de datos`
3. `1e23269` - `feat: implementa vistas del modulo cliente para catalogo, pedidos y formulario interactivo`
4. `a1106e1` - `test: agrega seeders con datos de prueba reales para catalogo y pedidos`
5. `bfc7334` - `docs: agrega casos de prueba y tabla de avance del hito 2`
6. `docs: actualiza bitacora y genera informe de evidencias visuales`
