# Marketplace de Productos Artesanales

Plataforma web desarrollada con el framework Laravel 11 para la promocion y venta de productos artesanales. El proyecto cuenta con sistema de autenticacion, control de navegacion por roles (administrador y cliente), y el modulo principal del cliente con persistencia real en base de datos SQLite mediante el patron MVC.

---

## Credenciales de Prueba

Para la revision del sistema y sus diferentes niveles de acceso, se han generado los siguientes usuarios de prueba mediante el seeder:

| Rol | Correo Electronico | Contrasena | Descripcion de Acceso |
|---|---|---|---|
| Administrador | `admin@udh.edu.pe` | `password123` | Acceso a panel de administracion, gestion de usuarios y categorias |
| Cliente | `cliente@udh.edu.pe` | `password123` | Acceso a catalogo de artesanias, mis pedidos y registro de solicitudes |

---

## Requisitos del Sistema

* PHP 8.2 o superior (con extensiones `pdo_sqlite` y `sqlite3`)
* Composer
* Node.js y npm
* Git

---

## Pasos para la Instalacion y Ejecucion

1. Posicionarse en la carpeta del proyecto Laravel:
```bash
cd sistema-lp3
```

2. Instalar dependencias del backend y frontend:
```bash
composer install
npm install
npm run build
```

3. Crear el archivo de configuracion local y generar la clave de aplicacion:
```bash
cp .env.example .env
php artisan key:generate
```

4. Crear la base de datos SQLite y ejecutar las migraciones junto con los seeders de prueba:
```bash
touch database/database.sqlite
php artisan migrate:fresh --seed
```

5. Iniciar el servidor local de desarrollo:
```bash
php artisan serve
```

La aplicacion se encontrara accesible en: `http://127.0.0.1:8000`

---

## Modulos y Rutas Implementadas

* **Publico (Invitado):**
  * `/`: Pagina de bienvenida publica del marketplace.
  * `/login`: Formulario de inicio de sesion.
  * `/register`: Formulario de registro de nuevas cuentas.

* **General (Usuarios autenticados):**
  * `/dashboard`: Panel principal con opciones diferenciadas segun el rol del usuario autenticado.

* **Modulo Administrador (Hito 1):**
  * `/admin/usuarios`: Vista de tabla de usuarios registrados.
  * `/admin/formulario`: Formulario para registro de categorias de artesanias (con proteccion CSRF y validacion).

* **Modulo Principal del Cliente (Hito 2 - Extremo a Extremo con Base de Datos):**
  * `/cliente/productos`: Catalogo de productos artesanales disponibles consultados desde la base de datos.
  * `/cliente/pedidos`: Listado del historial de pedidos del cliente autenticado con datos persistidos en SQLite.
  * `/cliente/formulario`: Formulario para solicitud de nuevos pedidos con validacion, persistencia y confirmacion en tiempo real.

---

## Documentacion del Proyecto

* **Hito 1:**
  * `docs/branding.md`: Especificacion de la paleta de colores del proyecto y variables CSS.
  * `docs/matriz_navegacion.md`: Matriz de rutas, metodos HTTP y permisos de acceso por rol.
  * `docs/evidencias/`: Capturas de pantalla del Hito 1.

* **Hito 2:**
  * `docs/hito2/avance.md` (y `.docx`): Tabla de avance del modulo principal del cliente (Anexo A).
  * `docs/hito2/pruebas.md` (y `.docx`): Casos de prueba manuales ejecutados sobre el modulo (Anexo B).
  * `docs/hito2/informe_evidencias.md` (y `.docx`): Informe detallado de evidencias visuales, comparacion antes/despues y datos en SQLite.
  * `docs/hito2/evidencias/`: Capturas de pantalla numeradas y descriptivas del Hito 2.
  * `docs/bitacora.md` (y `.docx`): Bitacora de desarrollo actualizada con horas y sesiones (Anexo C).
