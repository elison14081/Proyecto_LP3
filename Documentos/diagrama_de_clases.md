classDiagram
    class Usuario {
        +int idUsuario
        +String nombre
        +String email
        +String password
        +String tipoUsuario
        +registrar()
        +login()
    }

    class Tienda {
        +int idTienda
        +String nombreTienda
        +String descripcion
        +String region
        +actualizarTienda()
    }

    class Producto {
        +int idProducto
        +String titulo
        +String descripcion
        +float precio
        +String categoria
        +String region
        +crearProducto()
        +editarProducto()
    }

    class Pedido {
        +int idPedido
        +Date fecha
        +float total
        +String estado
        +procesarPago()
    }

    class Reseña {
        +int idReseña
        +int calificacion
        +String comentario
        +crearReseña()
    }

    Usuario "1" -- "0..1" Tienda : posee >
    Tienda "1" --> "*" Producto : publica >
    Usuario "1" --> "*" Pedido : realiza >
    Pedido "*" --> "*" Producto : contiene >
    Usuario "1" --> "*" Reseña : escribe >
    Producto "1" --> "*" Reseña : recibe >