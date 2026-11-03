```mermaid
graph LR
    %% Actores (Formas circulares)
    Artesano((Artesano))
    Comprador((Comprador))

    %% Sistema Central (Protegido con corchetes para evitar el bucle de GitHub)
    subgraph Marketplace [Marketplace de Productos Artesanales]
        UC1([Registrarse e Iniciar Sesión])
        UC2([Configurar Tienda Personal])
        UC3([Publicar y Gestionar Productos])
        UC8([Monitorear Ventas y Pedidos])
        
        UC4([Explorar Catálogo y Filtros])
        UC5([Gestionar Carrito de Compras])
        UC6([Realizar Pago Seguro])
        UC7([Dejar Valoraciones y Reseñas])
    end

    %% Relaciones (Líneas sólidas sin flechas según el estándar UML)
    Artesano --- UC1
    Artesano --- UC2
    Artesano --- UC3
    Artesano --- UC8

    Comprador --- UC1
    Comprador --- UC4
    Comprador --- UC5
    Comprador --- UC6
    Comprador --- UC7

    %% Paleta de colores para un diseño más bonito
    style Marketplace fill:#f4f7f6,stroke:#2c3e50,stroke-width:2px,color:#333
    style Artesano fill:#f39c12,stroke:#e67e22,stroke-width:2px,color:#fff
    style Comprador fill:#2980b9,stroke:#2573a6,stroke-width:2px,color:#fff
    style UC1 fill:#fff,stroke:#34495e,stroke-width:1px
    style UC2 fill:#fff,stroke:#34495e,stroke-width:1px
    style UC3 fill:#fff,stroke:#34495e,stroke-width:1px
    style UC4 fill:#fff,stroke:#34495e,stroke-width:1px
    style UC5 fill:#fff,stroke:#34495e,stroke-width:1px
    style UC6 fill:#fff,stroke:#34495e,stroke-width:1px
    style UC7 fill:#fff,stroke:#34495e,stroke-width:1px
    style UC8 fill:#fff,stroke:#34495e,stroke-width:1px
