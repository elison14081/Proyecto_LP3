# Marketplace de Productos Artesanales - Hito 1

## Descripcion del Proyecto
Este proyecto corresponde al desarrollo de una plataforma web para la difusion y comercializacion de productos artesanales locales y regionales, desarrollada sobre el framework Laravel 11.

El objetivo del Hito 1 es presentar la base funcional del sistema: autenticacion integrada, vistas de interfaz con datos estaticos (sin acceso a base de datos en las vistas), navegacion diferenciada por tipo de usuario (administrador, cliente e invitado) y la propuesta inicial de colores del branding.

---

## Informacion Academica
* **Universidad:** Universidad de Huanuco (UDH)
* **Curso:** Lenguaje de Programacion III
* **Docente:** Mg. Omar Sulca Correa
* **Estudiante:** Elison Vargas Muñoz (elizon14071@gmail.com)
* **Entrega:** Hito 1

---

## Credenciales de Prueba (Seeder)

Para la revision del sistema en el aula, se crearon los siguientes usuarios de prueba mediante el seeder:

| Tipo de Usuario | Correo de Prueba | Contrasena | Ruta Principal |
|---|---|---|---|
| Administrador | `admin@udh.edu.pe` | `password123` | `/dashboard` (opciones de admin) |
| Cliente | `cliente@udh.edu.pe` | `password123` | `/dashboard` (opciones de cliente) |

---

## Requisitos Previos
* PHP 8.2 o superior (con extensiones sqlite3 y pdo_sqlite activas).
* Composer.
* Node.js y npm.
* Git.

---

## Pasos para Ejecutar el Proyecto

1. Abrir la terminal en la carpeta del proyecto Laravel:
```bash
cd sistema-lp3
```

2. Instalar las dependencias de PHP y JavaScript:
```bash
composer install
npm install
npm run build
```

3. Crear el archivo de entorno y generar la clave de la aplicacion:
```bash
cp .env.example .env
php artisan key:generate
```

4. Crear la base de datos SQLite y ejecutar las migraciones con los datos de prueba:
```bash
touch database/database.sqlite
php artisan migrate:fresh --seed
```

5. Iniciar el servidor de desarrollo:
```bash
php artisan serve
```

La aplicacion se encontrara accesible en: `http://127.0.0.1:8000`

---

## Alcance del Hito 1

1. **Autenticacion:**
   * Registro, login y cierre de sesion operativos mediante Laravel Breeze.
   * Pagina de bienvenida publica y dashboard para usuarios autenticados.
2. **Navegacion por Rol y Middleware:**
   * Menus condicionales segun el tipo de usuario autenticado o invitado.
   * Middleware `CheckRole` que restringe el acceso: si un invitado ingresa a una ruta privada es enviado al login; si un cliente intenta entrar a una ruta de administrador recibe error 403.
3. **Vistas sin Consultas a Base de Datos:**
   * Administrador:
     * Tabla: `resources/views/admin/usuarios.blade.php` (datos estaticos definidos en `AdminController`).
     * Formulario: `resources/views/admin/formulario.blade.php` (con `@csrf` y visualizacion de errores).
   * Cliente:
     * Tabla: `resources/views/cliente/pedidos.blade.php` (datos estaticos definidos en `ClienteController`).
     * Formulario: `resources/views/cliente/formulario.blade.php` (con `@csrf` y visualizacion de errores).
4. **Branding (Colores):**
   * Paleta definida en variables CSS en `resources/css/app.css`:
     * Primario: `#2c3e50`
     * Secundario: `#566573`
     * Acento: `#d35400`
     * Fondo: `#f8f9fa`
     * Texto: `#212529`
   * Documentacion en `docs/branding.md`.
5. **Evidencias y Bitacora:**
   * Capturas de pantalla numeradas en `docs/evidencias/`.
   * Matriz de navegacion en `docs/matriz_navegacion.md`.
   * Bitacora de desarrollo en `docs/bitacora.md` y `docs/bitacora.docx`.

---

## Instrucciones para el Docente
1. El repositorio es de caracter privado.
2. Se envio la invitacion como colaborador al correo institucional del docente: `omar.sulca@udh.edu.pe`.
