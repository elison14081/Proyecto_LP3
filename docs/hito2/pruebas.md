# Casos de Prueba - Modulo Cliente (Hito 2)

Registro de pruebas manuales ejecutadas sobre las funcionalidades del modulo principal del cliente.

---

## Casos de Prueba Ejecutados

| N.º | Caso de prueba | Pasos | Resultado esperado / obtenido | Estado |
|---|---|---|---|---|
| 1 | Registro de pedido con campos obligatorios vacios | 1. Iniciar sesion como cliente.<br>2. Ingresar a la ruta `/cliente/formulario`.<br>3. Dejar vacio el campo de producto o direccion y enviar el formulario. | Muestra mensajes de validacion indicando los campos faltantes sin guardar el registro.<br>/ Se muestran alertas de error claras en la interfaz. | Aprobado |
| 2 | Registro con cantidad invalida (menor a 1) | 1. Ingresar al formulario de pedidos.<br>2. Seleccionar un producto del catalogo.<br>3. Colocar cantidad 0 o negativa.<br>4. Enviar formulario. | Rechaza el envio indicando que la cantidad minima permitida es 1 unidad.<br>/ Muestra el mensaje de error de validacion correspondiente. | Aprobado |
| 3 | Registro exitoso de nuevo pedido de artesania | 1. Seleccionar 'Torito de Pucara en Ceramica'.<br>2. Ingresar cantidad 2 y direccion de envio valida.<br>3. Hacer clic en 'Registrar y Guardar Pedido'. | Guarda el registro en la base de datos, genera codigo correlativo y redirige con mensaje de exito.<br>/ Redireccion correcta a `/cliente/pedidos` con alerta verde y nuevo registro visible. | Aprobado |
| 4 | Consulta de historial de pedidos del cliente | 1. Iniciar sesion con credenciales de cliente.<br>2. Navegar a 'Mis Pedidos' desde el menu principal. | Obtiene y lista en la tabla unicamente los pedidos asociados al usuario autenticado desde SQLite.<br>/ Se renderiza la tabla con los datos reales en tiempo real. | Aprobado |
| 5 | Intento de acceso de otro rol a ruta protegida de cliente | 1. Iniciar sesion con usuario administrador (`admin@udh.edu.pe`).<br>2. Intentar ingresar directamente a la URL `/cliente/pedidos`. | Deniega el acceso mediante el middleware y muestra la vista de error 403 Forbidden.<br>/ Acceso bloqueado con respuesta HTTP 403. | Aprobado |

