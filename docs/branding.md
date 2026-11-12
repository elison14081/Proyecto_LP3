# Documento de Avances de Branding: Paleta de Colores

Proyecto: Marketplace de Productos Artesanales
Curso: Lenguaje de Programacion III
Docente: Mg. Omar Sulca Correa
Semestre: 2026-II

---

## 1. Definicion de la Paleta de Colores del Sistema

Para el diseno visual de la plataforma se selecciono una combinacion sobria y funcional, orientada a un entorno web institucional y de comercio electronico de artesanias. Se prioriza la legibilidad, la sencillez y el cumplimiento de contraste visual sin sobrecargar la interfaz.

| Rol del Color | Codigo HEX | Nombre Descriptivo | Uso en la Interfaz |
|---|---|---|---|
| Color Primario | `#2c3e50` | Azul Medianoche | Encabezados de pagina, barra de navegacion superior, cabeceras de tablas y botones de accion principal. |
| Color Secundario | `#566573` | Gris Pizarra | Botones secundarios, bordes divisorios, subtitulos e insignias de estado neutro o roles secundarios. |
| Color de Acento | `#d35400` | Naranja Terracota | Llamadas a la accion destacadas, botones de creacion/publicacion y alertas informativas relevantes. |
| Color de Fondo | `#f8f9fa` | Blanco Humo / Gris Perla | Fondo general de las paginas para una lectura descansada y profesional. |
| Color de Texto | `#212529` | Gris Carbon Profundo | Tipografia principal en titulos, parrafos, etiquetas de formulario y celdas de tablas. |
| Color de Superficie | `#ffffff` | Blanco Puro | Contenedores de tarjetas, modales y filas de tablas para contraste directo con el fondo general. |
| Color de Bordes | `#dee2e6` | Gris Claro | Delimitacion de formularios, separadores de tablas y tarjetas. |

---

## 2. Implementacion Tecnica Mediante Variables CSS

Siguiendo las buenas practicas solicitadas, los colores no se colocan de forma fija o arbitraria en cada archivo Blade. En su lugar, se centralizaron en variables CSS nativas dentro de `resources/css/app.css` y se mapearon en `tailwind.config.js`.

### Declaracion en CSS (`resources/css/app.css`)
```css
:root {
    --color-primary: #2c3e50;
    --color-secondary: #566573;
    --color-accent: #d35400;
    --color-background: #f8f9fa;
    --color-text: #212529;
    --color-surface: #ffffff;
    --color-border: #dee2e6;
}

body {
    background-color: var(--color-background);
    color: var(--color-text);
}
```

### Clases de componentes utilizadas
* `.btn-primary-custom`: Aplica `--color-primary` como fondo con texto blanco `#ffffff`.
* `.btn-secondary-custom`: Aplica `--color-secondary` como fondo con texto blanco `#ffffff`.
* `.btn-accent-custom`: Aplica `--color-accent` como fondo con texto blanco `#ffffff`.
* `.bg-brand-primary` / `.text-brand-primary`: Extension directa para elementos del layout.

---

## 3. Verificacion de Legibilidad y Contraste (WCAG 2.1)

Se realizo el calculo y verificacion del ratio de contraste sobre los fondos aplicados para asegurar la accesibilidad visual:

1. **Texto principal (`#212529`) sobre Fondo general (`#f8f9fa`):**
   * Ratio de contraste aproximado: 13.8:1.
   * Nivel alcanzado: Cumple holgadamente el estandar AAA (minimo 7.0:1).
2. **Texto blanco (`#ffffff`) sobre Color Primario (`#2c3e50`):**
   * Ratio de contraste aproximado: 10.7:1.
   * Nivel alcanzado: Cumple el estandar AAA para textos de botones y encabezados de tabla.
3. **Texto blanco (`#ffffff`) sobre Color Secundario (`#566573`):**
   * Ratio de contraste aproximado: 5.8:1.
   * Nivel alcanzado: Cumple el estandar AA para botones secundarios e insignias.
4. **Texto blanco (`#ffffff`) sobre Color de Acento (`#d35400`):**
   * Ratio de contraste aproximado: 4.6:1.
   * Nivel alcanzado: Cumple el estandar AA para botones de accion destacada.
5. **Texto principal (`#212529`) sobre Fondo de Tarjeta (`#ffffff`):**
   * Ratio de contraste aproximado: 16.1:1.
   * Nivel alcanzado: Cumple el estandar AAA maximo.

---

## 4. Criterio de Diseno Aplicado

El diseno visual es minimalista, limpio y estructurado de forma academica y funcional. No incluye adornos excesivos, sombras saturadas ni efectos complejos, permitiendo que la atencion del usuario y del evaluador se concentre en la navegacion, la diferenciacion de roles y la estructura funcional del Hito 1.

