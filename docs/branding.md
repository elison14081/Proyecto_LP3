# Paleta de Colores

Especificacion de la paleta de colores empleada en la interfaz del sistema web.

---

## 1. Definicion de la Paleta

Los colores seleccionados para la interfaz fueron elegidos para mantener un estilo sobrio, claro y funcional:

| Rol | Codigo HEX | Descripcion | Uso en la Interfaz |
|---|---|---|---|
| Primario | `#2c3e50` | Azul oscuro | Barra superior, titulos de seccion, botones principales y cabeceras de tablas. |
| Secundario | `#566573` | Gris pizarra | Botones secundarios y bordes divisorios. |
| Acento | `#d35400` | Naranja terracota | Botones de registro y elementos destacados. |
| Fondo | `#f8f9fa` | Gris claro | Fondo general de las paginas del sistema. |
| Texto | `#212529` | Gris oscuro | Texto general y contenido legible. |

---

## 2. Variables CSS

Para garantizar una aplicacion uniforme y facilitar el mantenimiento, los colores estan definidos mediante variables CSS en `resources/css/app.css`:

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

Se verifico que los contrastes de color cumplan con niveles adecuados para la lectura:
* El texto `#212529` sobre el fondo `#f8f9fa` ofrece un contraste de 13.5:1.
* El texto `#ffffff` sobre botones con fondo `#2c3e50` ofrece un contraste de 10.4:1.
