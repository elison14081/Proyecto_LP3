graph TD
    subgraph Sistema Marketplace de Artesanías
        UC1[Registrarse / Iniciar Sesión]
        UC2[Configurar Tienda Personal]
        UC3[Publicar / Gestionar Productos]
        UC4[Explorar Catálogo por Categoría / Región]
        UC5[Gestionar Carrito y Compras]
        UC6[Realizar Pago Seguro]
        UC7[Dejar Valoraciones]
        UC8[Monitorear Ventas y Pedidos]
    end
    
    Artesano[Artesano / Productor] --> UC1
    Artesano --> UC2
    Artesano --> UC3
    Artesano --> UC8
    
    Comprador --> UC1
    Comprador --> UC4
    Comprador --> UC5
    Comprador --> UC5 --> UC6
    Comprador --> UC7