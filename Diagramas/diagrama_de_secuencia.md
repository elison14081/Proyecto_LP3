```mermaid
sequenceDiagram
    autonumber
    actor C as Comprador
    participant V as :VistaCarrito (Boundary)
    participant CP as :ControladorPedido (Control)
    participant P as :Producto (Entity)
    participant Ped as :Pedido (Entity)
    participant Pago as :PasarelaPago

    C->>V: Presiona "Realizar Pago Seguro"
    activate V
    
    V->>CP: procesarCompra(idComprador, carrito)
    activate CP
    
    CP->>P: verificarStock(items)
    activate P
    P-->>CP: Stock disponible confirmado
    deactivate P
    
    CP->>Ped: registrarPedido(idComprador, items)
    activate Ped
    Ped-->>CP: Pedido generado (Estado: Pendiente)
    deactivate Ped
    
    CP->>Pago: iniciarTransaccion(total, datosTarjeta)
    activate Pago
    Pago-->>CP: Transacción aprobada
    deactivate Pago
    
    CP->>Ped: actualizarEstado("Pagado")
    activate Ped
    Ped-->>CP: Estado actualizado correctamente
    deactivate Ped
    
    CP->>P: descontarStock(items)
    activate P
    P-->>CP: Stock actualizado
    deactivate P
    
    CP-->>V: retornarConfirmacion(comprobante)
    deactivate CP
    
    V-->>C: Muestra mensaje de "Compra Exitosa"
    deactivate V
