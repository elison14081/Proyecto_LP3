# Avance de Branding: Paleta de Colores - Hito 1

Proyecto: Marketplace de Productos Artesanales
Curso: Lenguaje de Programacion III
Docente: Mg. Omar Sulca Correa

---

## 1. Definicion de la Paleta de Colores

Para el diseno de la interfaz se definio una paleta de colores simple y funcional:

| Rol | Codigo HEX | Descripcion | Uso en la Interfaz |
|---|---|---|---|
| Primario | `#2c3e50` | Azul oscuro | Encabezados de pagina, barra de navegacion, botones principales y cabeceras de tablas. |
| Secundario | `#566573` | Gris pizarra | Botones secundarios y bordes. |
| Acento | `#d35400` | Naranja terracota | Boton de registro y enlaces destacados. |
| Fondo | `#f8f9fa` | Gris claro | Fondo general del cuerpo de la aplicacion. |
| Texto | `#212529` | Gris oscuro | Texto general y contenido legible. |

---

## 2. Aplicacion Mediante Variables CSS

Los colores estan centralizados en variables CSS dentro de `resources/css/app.css` para evitar escribir colores fijos en cada vista:

```css
:root {
    --color-primary: #2c3e50;
    --color-secondary: #566573;
    --color-accent: #d35400;
    --color-background: #f8f9fa;
    --color-text: #212529;
}
```

---

## 3. Legibilidad y Contraste

Se verifico que el contraste entre el texto y los fondos sea adecuado para una lectura comoda:
* El texto `#212529` sobre el fondo `#f8f9fa` ofrece una relacion de contraste superior a 13:1, cumpliendo con el estandar de accesibilidad.
* El texto blanco `#ffffff` sobre el color primario `#2c3e50` supera 10:1 de contraste en botones y cabeceras.
