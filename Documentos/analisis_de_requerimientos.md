# Análisis de Requerimientos - Marketplace de Productos Artesanales

## 1. Requerimientos Funcionales (RF)
* **RF01 - Registro y Autenticación:** El sistema debe permitir el registro de nuevos usuarios (Artesanos y Compradores) y el inicio de sesión seguro mediante credenciales.
* **RF02 - Configuración de Tienda:** El artesano debe poder crear y configurar su tienda personal (nombre, biografía, región y datos de contacto).
* **RF03 - Publicación de Productos:** El artesano debe poder registrar, editar y eliminar productos indicando título, descripción, fotografías, categoría, región de origen y precio.
* **RF04 - Exploración y Búsqueda:** El comprador debe poder buscar y filtrar el catálogo de productos por categorías o región geográfica.
* **RF05 - Gestión de Carrito:** El comprador debe poder agregar, modificar o quitar productos de su carrito de compras.
* **RF06 - Procesamiento de Pagos:** El sistema debe permitir realizar pagos seguros y procesar transacciones de los pedidos.
* **RF07 - Valoraciones y Reseñas:** El comprador debe poder dejar calificaciones y comentarios en los productos comprados.
* **RF08 - Panel de Métricas:** El sistema debe proveer un panel de control para que cada vendedor monitoree sus ventas y la gestión de sus pedidos.

## 2. Requerimientos No Funcionales (RNF)
* **RNF01 - Seguridad:** Las contraseñas de los usuarios deben almacenarse de forma cifrada (ej. mediante hashing seguro como bcrypt) y las transacciones de pago deben estar protegidas bajo protocolo HTTPS/SSL.
* **RNF02 - Disponibilidad:** La plataforma debe estar disponible 24/7 para garantizar el acceso global de compradores y artesanos.
* **RNF03 - Rendimiento:** Las consultas al catálogo de productos deben cargarse en menos de 2 segundos para asegurar una buena experiencia de usuario.
* **RNF04 - Usabilidad:** La interfaz debe ser intuitiva y responsiva (adaptable a dispositivos móviles y de escritorio).