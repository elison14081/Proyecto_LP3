# Marketplace de Productos Artesanales

## Descripcion del Proyecto
El comercio electronico ha abierto grandes oportunidades para artesanos y pequenos productores locales que antes solo podian vender en ferias o mercados presenciales. Plataformas globales como Etsy han demostrado el potencial que existe al conectar de manera directa a creadores independientes con compradores interesados en productos culturales, autenticos y hechos a mano.

Este proyecto plantea el desarrollo de una plataforma web de Marketplace de Productos Artesanales, desarrollada con el framework Laravel 11, disenada como un ecosistema digital que impulsa la digitalizacion del sector artesanal local y regional, facilitando tanto la gestion comercial de los productos como una experiencia de compra fluida, ordenada y segura.

---

## Informacion Academica
* **Institucion:** Universidad de Huanuco (UDH)
* **Curso:** Lenguaje de Programacion III
* **Docente:** Mg. Omar Sulca Correa
* **Hito Entregado:** Hito 1 - Base funcional del sistema, autenticacion, navegacion por roles, vistas sin BD y propuesta de branding.

---

## Objetivos del Sistema
* **Inclusion Digital:** Proveer una herramienta tecnologica accesible para que artesanos puedan digitalizar su catalogo y gestionar su propio espacio comercial.
* **Visibilidad Regional y Global:** Permitir que los compradores descubran articulos unicos categorizados por rubro (textileria, ceramica, alfareria, joyeria, escultura) o region de procedencia (Huanuco, Cusco, Ayacucho, Puno, Junin).
* **Confianza y Transparencia:** Fomentar un entorno confiable mediante verificacion de talleres, valoraciones de compras y seguimiento de pedidos.

---

## Actores y Tipos de Usuario
1. **Administrador:** Modera la plataforma, gestiona y audita las cuentas de usuarios y supervisa las categorias artesanales registradas.
2. **Artesano / Productor:** Publica sus piezas artesanales indicando precio, stock, origen y descripcion del proceso manual, monitoreando su catalogo e inventario.
3. **Cliente / Comprador:** Explora el catalogo, realiza solicitudes y pedidos personalizados, y efectua el seguimiento del estado de sus ordenes.
4. **Invitado (Guest):** Usuario sin sesion que puede visualizar la pagina de inicio informativa, explorar el acceso publico y registrarse con el rol deseado.

---

## Credenciales de Prueba (Hito 1)

Para la evaluacion del sistema en el aula y revision del docente, se han preconfigurado usuarios con contrasenas ficticias de prueba en la base de datos a traves de los Seeders:

| Rol de Usuario | Correo Electronico de Prueba | Contrasena de Acceso | Modulo Asignado |
|---|---|---|---|
| Administrador | `admin@artesanias.com` | `admin12345` | `/admin/dashboard` |
| Artesano | `artesano@artesanias.com` | `artesano123` | `/artesano/dashboard` |
| Cliente / Comprador | `cliente@artesanias.com` | `cliente123` | `/cliente/dashboard` |

> Nota: Las contrasenas son exclusivamente para fines de prueba academica.

---

## Requisitos del Entorno de Ejecucion
* PHP 8.2 o superior (con extensiones `pdo_sqlite`, `sqlite3`, `mbstring`, `openssl`, `xml`).
* Composer 2.x.
* Node.js (version 18 o superior) y npm.
* Git.

---

## Instrucciones para Ejecutar el Proyecto en el Aula

Sigue los siguientes pasos desde la terminal para inicializar el proyecto en cualquier maquina:

```bash
# 1. Clonar el repositorio (o abrir la carpeta del proyecto)
git clone https://github.com/elison14081/Proyecto_LP3.git
cd Proyecto_LP3/sistema-lp3

# 2. Instalar dependencias de PHP con Composer
composer install

# 3. Instalar dependencias de JavaScript y compilar assets
npm install
npm run build

# 4. Configurar el archivo de entorno
cp .env.example .env

# 5. Generar la clave de la aplicacion
php artisan key:generate

# 6. Crear el archivo de base de datos SQLite y ejecutar migraciones con seeders
touch database/database.sqlite
php artisan migrate:fresh --seed

# 7. Iniciar el servidor local de desarrollo
php artisan serve
```

La aplicacion estara disponible en el navegador web en la direccion: `http://127.0.0.1:8000`

---

## Estructura de Navegacion y Rutas del Sistema

* `/`: Pagina publica de bienvenida (muestra accesos a login/registro para invitados, o enlace directo al dashboard para usuarios autenticados).
* `/dashboard`: Panel principal comun que detecta el rol del usuario en sesion y presenta los enlaces directos a sus operaciones permitidas.
* `/admin/...`: Rutas privadas del modulo administrador protegidas por middleware (`role:admin`).
  * `/admin/dashboard`: Metricas generales del sistema.
  * `/admin/usuarios`: Tabla de usuarios registrados (datos de ejemplo estaticos).
  * `/admin/categorias/crear`: Formulario con validaciones para crear categorias.
* `/artesano/...`: Rutas privadas del modulo artesano protegidas por middleware (`role:artesano`).
  * `/artesano/dashboard`: Metricas de su taller.
  * `/artesano/productos`: Tabla de piezas en catalogo e inventario (datos de ejemplo estaticos).
  * `/artesano/productos/crear`: Formulario con validaciones para registrar productos.
* `/cliente/...`: Rutas privadas del modulo cliente protegidas por middleware (`role:cliente`).
  * `/cliente/dashboard`: Resumen de compras y actividad.
  * `/cliente/pedidos`: Tabla con historial de ordenes y estado de envio (datos de ejemplo estaticos).
  * `/cliente/pedidos/crear`: Formulario con validaciones para realizar pedidos personalizados.

---

## Proteccion de Rutas (Middleware)

* **Usuario no autenticado (Invitado):** Si intenta ingresar manualmente a cualquier ruta privada (ej. `/admin/dashboard`, `/artesano/productos`), el middleware `auth` lo redirige inmediatamente a la pantalla de login (`/login`).
* **Usuario sin permisos de rol:** Si un usuario autenticado intenta ingresar a una ruta que no le corresponde (por ejemplo, un cliente intentando ingresar a `/admin/dashboard`), el middleware `CheckRole` bloquea la peticion y responde con el codigo HTTP `403 Forbidden` y una vista de acceso denegado.

---

## Documentacion y Evidencias Incluidas

En la carpeta `docs/` se encuentran todas las evidencias y documentos estipulados para el Hito 1:
* `docs/branding.md`: Definicion de la paleta de colores institucional, codigos HEX, variables CSS y analisis de contraste WCAG.
* `docs/matriz_navegacion.md`: Matriz completa de rutas, metodos HTTP, controladores, roles y respuestas ante accesos no autorizados.
* `docs/bitacora.docx` y `docs/bitacora.md`: Bitacora cronologica de actividades, sesiones de trabajo, responsables y dificultades resueltas.
* `docs/evidencias/`: 18 capturas de pantalla nombradas de acuerdo con la especificacion:
  * `01-formulario-registro.png`
  * `02-usuario-registrado-exito.png`
  * `03-formulario-login.png`
  * `04-login-exitoso.png`
  * `05-bienvenida-invitado.png`
  * `06-bienvenida-usuario-autenticado.png`
  * `07-dashboard-menu-administrador.png`
  * `08-dashboard-menu-artesano.png`
  * `09-dashboard-menu-cliente.png`
  * `10-admin-formulario-categoria.png`
  * `11-admin-tabla-usuarios.png`
  * `12-artesano-formulario-producto.png`
  * `13-artesano-tabla-productos.png`
  * `14-cliente-formulario-pedido.png`
  * `15-cliente-tabla-pedidos.png`
  * `16-intento-acceso-sin-sesion-redireccion.png`
  * `17-intento-acceso-otro-rol-error-403.png`
  * `18-paleta-colores-interfaz.png`

---

## Condiciones de Entrega al Docente
1. El repositorio es de caracter privado.
2. Se debe invitar al docente como colaborador enviando la invitacion a: `omar.sulca@udh.edu.pe`.
3. Verificacion de privacidad: al abrir el enlace del repositorio en modo incognito sin sesion de GitHub, debe mostrar que no existe o requerir autenticacion.
