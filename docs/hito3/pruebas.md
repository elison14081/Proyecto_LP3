# Anexo B: Registro de Casos de Prueba Manuales

Proyecto: Marketplace de Productos Artesanales
Curso: Lenguaje de Programacion III
Hito: Hito 3 - Repositorio con el 70% de avance
Ambiente de ejecucion: Entorno local (PHP 8.2 / Laravel 11 / SQLite / Linux)

## 1. Descripcion de la Bateria de Pruebas

Para validar el 70% de funcionalidad operativa alcanzada, se ejecutaron 8 casos de prueba manuales que abarcan el flujo integral del sistema: control de autenticacion y roles, busqueda y filtrado en catalogo, registro de pedidos con validaciones, cancelacion de pedidos por el cliente, y actualizacion de estados por el administrador.

## 2. Matriz de Ejecucion de Pruebas

### CP-01: Autenticacion con rol cliente y acceso al dashboard
- **Modulo:** Autenticacion y Seguridad
- **Condicion previa:** Usuario registrado con correo `cliente@udh.edu.pe` y contrasena `password`.
- **Pasos de ejecucion:**
  1. Ingresar a `http://127.0.0.1:8000/login`.
  2. Introducir correo y contrasena en el formulario.
  3. Presionar el boton "Iniciar Sesion".
- **Resultado esperado:** Redireccion exitosa al Dashboard (`/dashboard`) mostrando mensaje de bienvenida y accesos directos al catalogo y a la lista de pedidos.
- **Resultado obtenido:** Acceso correcto, el dashboard despliega las opciones exclusivas para clientes.
- **Estado:** Aprobado

### CP-02: Control de acceso y proteccion de rutas con middleware
- **Modulo:** Control de Roles (CheckRole)
- **Condicion previa:** Sesion iniciada como usuario con rol `cliente`.
- **Pasos de ejecucion:**
  1. Digitar manualmente en el navegador la URL `http://127.0.0.1:8000/admin/usuarios` o `http://127.0.0.1:8000/admin/pedidos`.
  2. Intentar cargar la pagina.
- **Resultado esperado:** Bloqueo de peticion con codigo HTTP 403 Forbidden impidiendo el acceso a vistas administrativas.
- **Resultado obtenido:** Se despliega pantalla de error 403 de Laravel denegando el acceso.
- **Estado:** Aprobado

### CP-03: Busqueda y filtrado en catalogo de artesanias
- **Modulo:** Catalogo de Productos
- **Condicion previa:** Sesion iniciada como cliente en `http://127.0.0.1:8000/cliente/productos`.
- **Pasos de ejecucion:**
  1. Seleccionar la categoria "Textiles" en el selector de filtros.
  2. Escribir "Poncho" en la caja de busqueda por texto.
  3. Presionar el boton "Filtrar".
- **Resultado esperado:** La grilla muestra unicamente los productos que coinciden con la categoria "Textiles" y contienen el termino "Poncho".
- **Resultado obtenido:** Se visualiza unicamente el producto "Poncho de Lana de Alpaca" con su precio, stock y procedencia.
- **Estado:** Aprobado

### CP-04: Registro de nuevo pedido con datos validos
- **Modulo:** Gestion de Pedidos
- **Condicion previa:** Cliente autenticado en `http://127.0.0.1:8000/cliente/formulario`.
- **Pasos de ejecucion:**
  1. Seleccionar una artesania del listado disponible.
  2. Ingresar cantidad: 2.
  3. Ingresar direccion de entrega: "Jr. Dos de Mayo 450, Huanuco".
  4. Ingresar notas adicionales: "Entrega por la tarde".
  5. Presionar el boton "Registrar Pedido".
- **Resultado esperado:** Insercion en base de datos SQLite calculando el total (cantidad x precio_unitario), generacion de codigo correlativo (PED-XXXX) y redireccion al listado con alerta verde de confirmacion.
- **Resultado obtenido:** El pedido se guarda correctamente en la tabla `pedidos` y se muestra en la parte superior del listado personal.
- **Estado:** Aprobado

### CP-05: Validacion de formulario con datos incompletos
- **Modulo:** Validacion de Datos
- **Condicion previa:** Cliente en `http://127.0.0.1:8000/cliente/formulario`.
- **Pasos de ejecucion:**
  1. Dejar campos vacios o ingresar cantidad igual a 0.
  2. Presionar el boton "Registrar Pedido".
- **Resultado esperado:** Retorno al formulario con mensajes de error en rojo especificando que los campos son requeridos o deben ser mayores a 0, preservando los datos ya ingresados.
- **Resultado obtenido:** Se muestran alertas rojas bajo cada campo no conforme sin insertar registros nulos en la base de datos.
- **Estado:** Aprobado

### CP-06: Consulta de detalle de pedido
- **Modulo:** Gestion de Pedidos
- **Condicion previa:** Cliente con pedidos registrados en `http://127.0.0.1:8000/cliente/pedidos`.
- **Pasos de ejecucion:**
  1. Ubicar un pedido existente en la tabla.
  2. Presionar el boton "Ver Detalle".
- **Resultado esperado:** Carga de la vista `/cliente/pedidos/{id}` con el desglose del codigo, producto, precio unitario, cantidad, total, fecha y direccion de entrega.
- **Resultado obtenido:** La vista muestra correctamente todos los datos asociados al pedido seleccionado.
- **Estado:** Aprobado

### CP-07: Cancelacion de pedido en estado Pendiente
- **Modulo:** Gestion de Pedidos
- **Condicion previa:** Pedido con estado "Pendiente" registrado a nombre del cliente autenticado.
- **Pasos de ejecucion:**
  1. Ingresar al detalle del pedido pendiente.
  2. Presionar el boton rojo "Cancelar Pedido".
  3. Confirmar la solicitud.
- **Resultado esperado:** El registro en base de datos actualiza su columna `estado` a "Cancelado" y se deshabilita la opcion de re-cancelar.
- **Resultado obtenido:** El pedido pasa a estado "Cancelado" con etiqueta visual roja y se emite mensaje de confirmacion.
- **Estado:** Aprobado

### CP-08: Actualizacion de estado de pedido por el Administrador
- **Modulo:** Panel Administrativo
- **Condicion previa:** Sesion iniciada como usuario administrador (`admin@udh.edu.pe`) en `http://127.0.0.1:8000/admin/pedidos`.
- **Pasos de ejecucion:**
  1. Ubicar un pedido en la tabla de supervision global.
  2. Cambiar la seleccion del estado de "Pendiente" a "En camino".
  3. Presionar el boton "Guardar".
- **Resultado esperado:** Persistencia del nuevo estado en la base de datos SQLite y retroalimentacion inmediata mediante alerta de exito.
- **Resultado obtenido:** El estado se modifica de manera instantanea a "En camino" con su respectivo badge visual.
- **Estado:** Aprobado

## 3. Resumen de Resultados

- Total de casos ejecutados: 8
- Casos aprobados: 8 (100%)
- Casos observados o fallidos: 0 (0%)
- Conclusion: Las funcionalidades principales del 70% operan de forma estable y robusta sin caidas del servidor ni inconsistencias en la base de datos.

