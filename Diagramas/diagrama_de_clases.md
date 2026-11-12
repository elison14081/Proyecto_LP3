```mermaid
classDiagram
    class Usuario {
        -int id
        -String nombre
        -String correo
        -String contrasena
        +iniciarSesion()
        +cerrarSesion()
    }

    class Artesano {
        -String regionOrigen
        -String ruc
        +configurarTienda()
        +monitorearVentas()
    }

    class Comprador {
        -String direccionEnvio
        -String telefono
        +gestionarCarrito()
        +realizarPago()
    }

    class Tienda {
        -int idTienda
        -String nombreTienda
        -String descripcion
        +personalizarPerfil()
    }

    class Producto {
        -int idProducto
        -String nombre
        -float precio
        -int stock
        -String categoria
        +modificarStock()
    }

    class Pedido {
        -int idPedido
        -Date fecha
        -float total
        -String estado
        +procesarPago()
    }

    class Valoracion {
        -int idValoracion
        -int estrellas
        -String comentario
        +publicarResena()
    }

    %% Relaciones de Herencia
    Usuario <|-- Artesano
    Usuario <|-- Comprador

    %% Relaciones de Composición y Asociación con multiplicidad
    Artesano "1" *-- "1" Tienda
    Tienda "1" *-- "0..*" Producto
    Comprador "1" *-- "0..*" Pedido
    Pedido "1" *-- "1..*" Producto
    Comprador "1" --> "0..*" Valoracion
    Producto "1" --> "0..*" Valoracion
