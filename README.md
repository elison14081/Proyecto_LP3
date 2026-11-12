# Marketplace de Productos Artesanales

Plataforma web desarrollada con el framework Laravel 11 para la promocion y venta de productos artesanales. El proyecto cuenta con sistema de autenticacion, control de navegacion por roles (administrador y cliente), vistas con interfaces estaticas y la definicion de la paleta de colores del sistema.

---

## Credenciales de Prueba

Para la revision del sistema y sus diferentes niveles de acceso, se han generado los siguientes usuarios de prueba mediante el seeder:

| Rol | Correo Electronico | Contrasena | Descripcion de Acceso |
|---|---|---|---|
| Administrador | `admin@udh.edu.pe` | `password123` | Acceso a panel de administracion, gestion de usuarios y categorias |
| Cliente | `cliente@udh.edu.pe` | `password123` | Acceso a panel de cliente, catalogo y registro de pedidos |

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

4. Crear la base de datos SQLite y ejecutar las migraciones junto con el seeder:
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

* **Modulo Administrador:**
  * `/admin/usuarios`: Vista de tabla de usuarios registrados (datos estaticos).
  * `/admin/formulario`: Formulario para registro de categorias de artesanias (con proteccion CSRF y validacion).

* **Modulo Cliente:**
  * `/cliente/pedidos`: Vista de tabla del historial de pedidos (datos estaticos).
  * `/cliente/formulario`: Formulario para realizacion de pedidos de artesanias (con proteccion CSRF y validacion).

---

## Documentacion

* `docs/branding.md`: Especificacion de la paleta de colores del proyecto y variables CSS.
* `docs/matriz_navegacion.md`: Matriz completa de rutas, metodos HTTP y permisos de acceso por rol.
* `docs/bitacora.md`: Registro de sesiones de trabajo del desarrollo.
* `docs/evidencias/`: Capturas de pantalla con las pruebas visuales del funcionamiento del sistema.
