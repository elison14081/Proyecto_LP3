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

* **Modulo Administrador:**
  * `/admin/usuarios`: Vista de gestion de usuarios conectados en tiempo real a SQLite.
  * `/admin/pedidos`: Supervision global de pedidos de clientes y actualizacion dinamica de estado.
  * `/admin/pedidos/{id}/estado`: Ruta POST para actualizacion de estado del pedido.
  * `/admin/formulario`: Formulario para registro de categorias de artesanias (con proteccion CSRF y validacion).

* **Modulo del Cliente (Operativo al 100%):**
  * `/cliente/productos`: Catalogo de productos artesanales con busqueda predictiva por texto y filtro por categoria.
  * `/cliente/pedidos`: Listado del historial de compras personales del cliente autenticado.
  * `/cliente/pedidos/{id}`: Vista detallada de un pedido especifico con desglose de importes.
  * `/cliente/pedidos/{id}/cancelar`: Ruta POST para cancelacion segura de pedidos en estado Pendiente.
  * `/cliente/formulario`: Formulario para solicitud de nuevos pedidos con validacion, persistencia y confirmacion inmediata.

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

* **Hito 3 (Avance al 70%):**
  * `docs/hito3/avance.md` (y `.docx`): Tabla ponderada de estimacion y control de avance al 70% (Anexo A).
  * `docs/hito3/pruebas.md` (y `.docx`): Matriz de 8 casos de prueba manuales del flujo operativo (Anexo B).
  * `docs/hito3/errores.md` (y `.docx`): Registro de incidencias tecnicas detectadas y solucionadas (Anexo C).
  * `docs/hito3/plan.md` (y `.docx`): Plan de trabajo y gestion de riesgos para el 30% restante (Anexo D).
  * `docs/hito3/informe-evidencias.md` (y `.docx`, `.pdf`): Informe formal de evidencias visuales con 11 capturas.
  * `docs/hito3/capturas/`: Directorio con las 11 capturas de pantalla de evidencias del Hito 3.
  * `database/script.sql`: Script SQL con estructura de tablas y datos iniciales de SQLite.
  * `docs/bitacora.md` (y `.docx`): Bitacora de desarrollo con sesiones, horas y actividades actualizadas (Anexo E).
